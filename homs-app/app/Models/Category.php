<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['department_id', 'sla_id', 'code', 'name', 'icon', 'color', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function department() { return $this->belongsTo(Department::class); }
    public function sla() { return $this->belongsTo(ServiceLevelAgreement::class, 'sla_id'); }
    public function incidents() { return $this->hasMany(Incident::class); }
}
