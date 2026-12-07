<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Area;
use App\Models\Category;
use App\Models\Incident;
use App\Models\IncidentPriority;
use App\Models\IncidentStatus;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicReportController extends Controller
{
    public function create(string $token)
    {
        $area = Area::where('qr_token', $token)->where('is_active', true)->firstOrFail();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('public-report.create', compact('area', 'categories'));
    }

    public function store(Request $request, string $token)
    {
        $area = Area::where('qr_token', $token)->where('is_active', true)->firstOrFail();
        $data = $request->validate([
            'reporter_name' => ['required', 'string', 'max:150'], 'reporter_phone' => ['nullable', 'string', 'max:40'],
            'category_id' => ['required', 'integer', 'exists:categories,id'], 'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'], 'photo' => ['nullable', 'image', 'max:10240'],
        ]);
        $category = Category::whereKey($data['category_id'])->where('is_active', true)->firstOrFail();
        $status = IncidentStatus::where('name', 'Menunggu Verifikasi')->firstOrFail();
        $priority = IncidentPriority::where('name', 'Sedang')->firstOrFail();
        $incident = Incident::create([
            'incident_number' => 'TEMP-'.Str::uuid(), 'area_id' => $area->id, 'category_id' => $category->id,
            'incident_status_id' => $status->id, 'priority_id' => $priority->id, 'reporter_type' => 'public',
            'reporter_id' => null, 'reporter_name' => $data['reporter_name'], 'reporter_phone' => $data['reporter_phone'] ?? null,
            'title' => $data['title'], 'description' => $data['description'], 'source' => 'qr', 'qr_token' => $token, 'reported_at' => now(),
        ]);
        $incident->update(['incident_number' => 'LPR-'.now()->format('Ymd').'-'.str_pad((string) $incident->id, 4, '0', STR_PAD_LEFT)]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $path = $file->store('incidents', 'public');
            Media::create(['module' => 'incident', 'module_id' => $incident->id, 'category' => 'report_photo', 'file_name' => $file->getClientOriginalName(), 'file_path' => $path, 'mime_type' => $file->getMimeType(), 'file_size' => $file->getSize(), 'uploaded_by' => null]);
        }
        ActivityLog::create(['user_id' => null, 'module' => 'incident', 'action' => 'public_report:'.$incident->incident_number, 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]);
        return redirect()->route('public.report.success', $incident->incident_number);
    }

    public function success(string $number)
    {
        $incident = Incident::where('incident_number', $number)->firstOrFail();
        return view('public-report.success', compact('incident'));
    }
}
