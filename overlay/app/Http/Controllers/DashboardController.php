<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\IncidentStatus;
use App\Models\WorkOrder;
use App\Models\WorkOrderStatus;
use App\Models\Area;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $pendingIncidentId = IncidentStatus::where('name', 'Menunggu Verifikasi')->value('id');
        $openWorkOrderIds = WorkOrderStatus::whereIn('name', ['Ditugaskan', 'Diterima', 'Dalam Proses', 'Menunggu Verifikasi'])->pluck('id');

        $incidents = Incident::with(['area', 'category', 'status', 'priority'])->latest('reported_at');
        if ($user->role?->name === 'pegawai') $incidents->where('reporter_id', $user->id);
        if ($user->role?->name === 'petugas') $incidents->whereHas('workOrders.assignees', fn ($q) => $q->where('users.id', $user->id));

        $workOrders = WorkOrder::with(['incident.area', 'status', 'assignees'])->latest();
        if ($user->role?->name === 'petugas') $workOrders->whereHas('assignees', fn ($q) => $q->where('users.id', $user->id));

        return view('dashboard', [
            'totalIncidents' => (clone $incidents)->count(),
            'pendingIncidents' => (clone $incidents)->where('incident_status_id', $pendingIncidentId)->count(),
            'openWorkOrders' => (clone $workOrders)->whereIn('work_order_status_id', $openWorkOrderIds)->count(),
            'totalAreas' => Area::where('is_active', true)->count(),
            'latestIncidents' => $incidents->take(8)->get(),
            'latestWorkOrders' => $workOrders->take(6)->get(),
        ]);
    }
}
