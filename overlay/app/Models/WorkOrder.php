<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $fillable = [
        'work_order_number', 'incident_id', 'department_id', 'created_by', 'work_order_status_id',
        'priority_id', 'deadline', 'started_at', 'completed_at', 'verified_at', 'verified_by', 'notes',
    ];
    protected function casts(): array { return ['deadline' => 'date', 'started_at' => 'datetime', 'completed_at' => 'datetime', 'verified_at' => 'datetime']; }
    public function incident() { return $this->belongsTo(Incident::class); }
    public function department() { return $this->belongsTo(Department::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function status() { return $this->belongsTo(WorkOrderStatus::class, 'work_order_status_id'); }
    public function priority() { return $this->belongsTo(IncidentPriority::class, 'priority_id'); }
    public function assignees() { return $this->belongsToMany(User::class, 'work_order_users')->withPivot('assigned_at', 'accepted_at', 'finished_at')->withTimestamps(); }
    public function progress() { return $this->hasMany(WorkOrderProgress::class)->latest(); }
    public function media() { return Media::where('module', 'work_order')->where('module_id', $this->id); }
}
