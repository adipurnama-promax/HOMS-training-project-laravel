<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Incident;
use App\Models\IncidentStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IncidentController extends Controller
{
    private function queryFor(Request $request)
    {
        $query = Incident::with(['area', 'category', 'status', 'priority', 'reporter'])->latest('reported_at');
        if ($request->user()->role?->name === 'pegawai') $query->where('reporter_id', $request->user()->id);
        if ($request->user()->role?->name === 'petugas') $query->whereHas('workOrders.assignees', fn ($q) => $q->where('users.id', $request->user()->id));
        return $query;
    }

    public function index(Request $request)
    {
        $query = $this->queryFor($request);
        if ($request->filled('status')) $query->whereHas('status', fn ($q) => $q->where('name', $request->input('status')));
        if ($request->filled('q')) $query->where(fn ($q) => $q->where('incident_number', 'like', '%'.$request->q.'%')->orWhere('title', 'like', '%'.$request->q.'%'));
        return view('incidents.index', ['incidents' => $query->paginate(20)->withQueryString(), 'statuses' => IncidentStatus::orderBy('id')->get()]);
    }

    public function show(Request $request, Incident $incident)
    {
        $user = $request->user();
        if ($user->role?->name === 'pegawai' && $incident->reporter_id !== $user->id) abort(403);
        if ($user->role?->name === 'petugas' && !$incident->workOrders()->whereHas('assignees', fn ($q) => $q->where('users.id', $user->id))->exists()) abort(403);
        $incident->load(['area.parent', 'category', 'status', 'priority', 'reporter', 'workOrders.status', 'workOrders.assignees', 'workOrders.department']);
        $media = $incident->media()->get();
        return view('incidents.show', ['incident' => $incident, 'media' => $media, 'departments' => Department::where('is_active', true)->orderBy('name')->get(), 'staff' => User::where('is_active', true)->whereHas('role', fn ($q) => $q->where('name', 'petugas'))->orderBy('name')->get()]);
    }

    public function verify(Request $request, Incident $incident)
    {
        if ($incident->status?->name !== 'Menunggu Verifikasi') return back()->withErrors(['status' => 'Hanya laporan yang menunggu verifikasi dapat diverifikasi.']);
        $incident->update(['incident_status_id' => IncidentStatus::where('name', 'Terverifikasi')->firstOrFail()->id, 'verified_at' => now()]);
        $this->audit($request, 'incident', 'verify:'.$incident->incident_number);
        return back()->with('success', 'Laporan terverifikasi. Sekarang buat work order untuk menindaklanjutinya.');
    }

    public function reject(Request $request, Incident $incident)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        if ($incident->status?->name !== 'Menunggu Verifikasi') return back()->withErrors(['status' => 'Hanya laporan yang menunggu verifikasi dapat ditolak.']);
        $incident->update(['incident_status_id' => IncidentStatus::where('name', 'Ditolak')->firstOrFail()->id]);
        \App\Models\Comment::create(['module' => 'incident', 'module_id' => $incident->id, 'user_id' => $request->user()->id, 'comment' => 'Laporan ditolak: '.$data['reason']]);
        $this->audit($request, 'incident', 'reject:'.$incident->incident_number);
        return redirect()->route('incidents.index')->with('success', 'Laporan ditolak.');
    }

    public function export(Request $request): StreamedResponse
    {
        $filename = 'homs-insiden-'.now()->format('Ymd-His').'.csv';
        return response()->streamDownload(function () use ($request) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nomor Insiden', 'Judul', 'Area', 'Kategori', 'Prioritas', 'Status', 'Pelapor', 'Tanggal Laporan']);
            $this->queryFor($request)->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $incident) fputcsv($out, [$incident->incident_number, $incident->title, $incident->area?->name, $incident->category?->name, $incident->priority?->name, $incident->status?->name, $incident->reporter_name, $incident->reported_at?->format('Y-m-d H:i:s')]);
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function audit(Request $request, string $module, string $action): void { ActivityLog::create(['user_id' => $request->user()->id, 'module' => $module, 'action' => $action, 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]); }
}
