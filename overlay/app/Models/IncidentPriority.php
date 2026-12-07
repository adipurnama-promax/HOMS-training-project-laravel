<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncidentPriority extends Model
{
    protected $table = 'priorities';
    protected $fillable = ['name', 'color', 'description'];
    public function incidents() { return $this->hasMany(Incident::class, 'priority_id'); }
    public function workOrders() { return $this->hasMany(WorkOrder::class, 'priority_id'); }
}
