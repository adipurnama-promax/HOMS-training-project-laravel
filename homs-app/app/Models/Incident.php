<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'incident_number', 'area_id', 'category_id', 'incident_status_id', 'priority_id',
        'reporter_type', 'reporter_id', 'reporter_name', 'reporter_phone', 'title',
        'description', 'source', 'qr_token', 'reported_at', 'verified_at', 'closed_at',
    ];
    protected function casts(): array { return ['reported_at' => 'datetime', 'verified_at' => 'datetime', 'closed_at' => 'datetime']; }
    public function area() { return $this->belongsTo(Area::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function status() { return $this->belongsTo(IncidentStatus::class, 'incident_status_id'); }
    public function priority() { return $this->belongsTo(IncidentPriority::class, 'priority_id'); }
    public function reporter() { return $this->belongsTo(User::class, 'reporter_id'); }
    public function workOrders() { return $this->hasMany(WorkOrder::class); }
    public function media() { return Media::where('module', 'incident')->where('module_id', $this->id); }
}
