<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['code', 'name', 'description', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function users() { return $this->hasMany(User::class); }
    public function areas() { return $this->hasMany(Area::class); }
    public function categories() { return $this->hasMany(Category::class); }
    public function workOrders() { return $this->hasMany(WorkOrder::class); }
}
