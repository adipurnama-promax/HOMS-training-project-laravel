<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderStatus extends Model
{
    protected $fillable = ['name'];
    public function workOrders() { return $this->hasMany(WorkOrder::class); }
}
