<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\HomsNotification;
use App\Models\Incident;
use App\Models\IncidentStatus;
use App\Models\Media;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderProgress;
use App\Models\WorkOrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WorkOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = WorkOrder::with(['incident.area', 'department', 'status', 'priority', 'assignees'])->latest();
        if ($request->user()->role?->name === 'petugas') $query->whereHas('assignees', fn ($q) => $q->where('users.id', $request->user()->id));
        if ($request->filled('status')) $query->whereHas('status', fn ($q) => $q->where('name', $request->status));
        return view('work-orders.index', ['workOrders' => $query->paginate(20)->withQueryString(), 'statuses' => WorkOrderStatus::orderBy('id')->get()]);
    }

    public function store(Request $request, Incident $incident)
    {
        if (!in_array($incident->status?->name, ['Terverifikasi', 'Dalam Penanganan'], true)) return back()->withErrors(['incident' => 'Insiden harus diverifikasi sebelum dibuatkan work order.']);
        $data = $request->validate([
            'department_id' => ['required', 'integer', 'exists:departments,id'], 'priority_id' => ['required', 'integer', 'exists:priorities,id'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'], 'notes' => ['nullable', 'string', 'max:3000'],
            'assignee_ids' => ['required', 'array', 'min:1'], 'assignee_ids.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
        ]);
        $petugasRoleId = \App\Models\Role::where('name', 'petugas')->value('id');
        $assignees = User::whereIn('id', $data['assignee_ids'])->where('is_active', true)->where('role_id', $petugasRoleId)->get();
        if ($assignees->count() !== count($data['assignee_ids'])) return back()->withErrors(['assignee_ids' => 'Semua petugas harus akun aktif dengan role Petugas.'])->withInput();

        $workOrder = DB::transaction(function () use ($request, $incident, $data, $assignees) {
            $status = WorkOrderStatus::where('name', 'Ditugaskan')->firstOrFail();
            $wo = WorkOrder::create(['work_order_number' => 'TEMP-'.Str::uuid(), 'incident_id' => $incident->id, 'department_id' => $data['department_id'], 'created_by' => $request->user()->id, 'work_order_status_id' => $status->id, 'priority_id' => $data['priority_id'], 'deadline' => $data['deadline'] ?? null, 'notes' => $data['notes'] ?? null]);
            $wo->update(['work_order_number' => 'WO-'.now()->format('Ymd').'-'.str_pad((string) $wo->id, 4, '0', STR_PAD_LEFT)]);
            foreach ($assignees as $assignee) {
                $wo->assignees()->attach($assignee->id, ['assigned_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
                HomsNotification::create(['user_id' => $assignee->id, 'title' => 'Work order baru', 'message' => $wo->work_order_number.' ditugaskan kepada Anda.', 'url' => route('work-orders.show', $wo), 'is_read' => false]);
            }
            $incident->update(['incident_status_id' => IncidentStatus::where('name', 'Dalam Penanganan')->firstOrFail()->id]);
            ActivityLog::create(['user_id' => $request->user()->id, 'module' => 'work_order', 'action' => 'create:'.$wo->work_order_number, 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]);
            return $wo;
        });
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Work order dibuat dan petugas sudah ditugaskan.');
    }

    public function show(Request $request, WorkOrder $workOrder)
    {
        if ($request->user()->role?->name === 'petugas' && !$workOrder->assignees()->where('users.id', $request->user()->id)->exists()) abort(403);
        $workOrder->load(['incident.area', 'incident.category', 'incident.status', 'department', 'creator', 'status', 'priority', 'assignees', 'progress.user']);
        return view('work-orders.show', ['workOrder' => $workOrder, 'media' => Media::where('module', 'work_order')->where('module_id', $workOrder->id)->get()]);
    }

    public function accept(Request $request, WorkOrder $workOrder)
    {
        $this->ensureAssignedOrPrivileged($request, $workOrder);
        $current = $workOrder->status?->name;
        if (!in_array($current, ['Ditugaskan', 'Diterima'], true)) return back()->withErrors(['status' => 'Work order ini tidak dapat diterima pada status sekarang.']);
        $user = $request->user();
        if ($workOrder->assignees()->where('users.id', $user->id)->exists()) $workOrder->assignees()->updateExistingPivot($user->id, ['accepted_at' => now(), 'updated_at' => now()]);
        $workOrder->update(['work_order_status_id' => WorkOrderStatus::where('name', 'Diterima')->firstOrFail()->id, 'started_at' => $workOrder->started_at ?? now()]);
        $this->audit($request, 'work_order', 'accept:'.$workOrder->work_order_number);
        return back()->with('success', 'Work order diterima.');
    }

    public function addProgress(Request $request, WorkOrder $workOrder)
    {
        $this->ensureAssignedOrPrivileged($request, $workOrder);
        if (in_array($workOrder->status?->name, ['Selesai', 'Dibatalkan', 'Menunggu Verifikasi'], true)) return back()->withErrors(['status' => 'Progres tidak dapat ditambahkan pada status ini.']);
        $data = $request->validate(['description' => ['required', 'string', 'max:3000'], 'photo' => ['nullable', 'image', 'max:10240']]);
        $progress = WorkOrderProgress::create(['work_order_id' => $workOrder->id, 'user_id' => $request->user()->id, 'description' => $data['description'], 'progress_status' => 'update']);
        if ($request->hasFile('photo')) {
            $file = $request->file('photo'); $path = $file->store('work-orders', 'public');
            Media::create(['module' => 'work_order', 'module_id' => $workOrder->id, 'category' => 'progress_photo', 'file_name' => $file->getClientOriginalName(), 'file_path' => $path, 'mime_type' => $file->getMimeType(), 'file_size' => $file->getSize(), 'uploaded_by' => $request->user()->id]);
        }
        $workOrder->update(['work_order_status_id' => WorkOrderStatus::where('name', 'Dalam Proses')->firstOrFail()->id, 'started_at' => $workOrder->started_at ?? now()]);
        $this->audit($request, 'work_order', 'progress:'.$workOrder->work_order_number.':'.$progress->id);
        return back()->with('success', 'Progres tersimpan.');
    }

    public function complete(Request $request, WorkOrder $workOrder)
    {
        $this->ensureAssignedOrPrivileged($request, $workOrder);
        if (!in_array($workOrder->status?->name, ['Diterima', 'Dalam Proses', 'Ditugaskan'], true)) return back()->withErrors(['status' => 'Status work order belum bisa diajukan untuk verifikasi.']);
        $request->validate(['completion_note' => ['nullable', 'string', 'max:2000']]);
        if ($request->filled('completion_note')) WorkOrderProgress::create(['work_order_id' => $workOrder->id, 'user_id' => $request->user()->id, 'description' => $request->completion_note, 'progress_status' => 'selesai_diajukan']);
        $workOrder->update(['work_order_status_id' => WorkOrderStatus::where('name', 'Menunggu Verifikasi')->firstOrFail()->id, 'completed_at' => now()]);
        $this->audit($request, 'work_order', 'submit_for_verification:'.$workOrder->work_order_number);
        return back()->with('success', 'Pekerjaan diajukan untuk verifikasi supervisor.');
    }

    public function verify(Request $request, WorkOrder $workOrder)
    {
        if ($workOrder->status?->name !== 'Menunggu Verifikasi') return back()->withErrors(['status' => 'Hanya work order yang menunggu verifikasi dapat diselesaikan.']);
        DB::transaction(function () use ($request, $workOrder) {
            $workOrder->update(['work_order_status_id' => WorkOrderStatus::where('name', 'Selesai')->firstOrFail()->id, 'verified_at' => now(), 'verified_by' => $request->user()->id]);
            $remaining = $workOrder->incident->workOrders()->whereHas('status', fn ($q) => $q->whereNotIn('name', ['Selesai', 'Dibatalkan']))->exists();
            if (!$remaining) $workOrder->incident->update(['incident_status_id' => IncidentStatus::where('name', 'Selesai')->firstOrFail()->id, 'closed_at' => now()]);
            $this->audit($request, 'work_order', 'verify_complete:'.$workOrder->work_order_number);
        });
        return back()->with('success', 'Penyelesaian work order diverifikasi.');
    }

    private function ensureAssignedOrPrivileged(Request $request, WorkOrder $workOrder): void
    {
        $role = $request->user()->role?->name;
        if ($role === 'petugas' && !$workOrder->assignees()->where('users.id', $request->user()->id)->exists()) abort(403);
    }
    private function audit(Request $request, string $module, string $action): void { ActivityLog::create(['user_id' => $request->user()->id, 'module' => $module, 'action' => $action, 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]); }
}
