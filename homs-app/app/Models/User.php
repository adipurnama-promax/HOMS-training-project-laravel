<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'password', 'role_id', 'department_id', 'employee_number',
        'phone', 'photo', 'position', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean'];
    }

    public function role() { return $this->belongsTo(Role::class); }
    public function department() { return $this->belongsTo(Department::class); }
    public function workOrders() { return $this->belongsToMany(WorkOrder::class, 'work_order_users')->withPivot('assigned_at', 'accepted_at', 'finished_at')->withTimestamps(); }
    public function workOrderProgress() { return $this->hasMany(WorkOrderProgress::class); }
}
