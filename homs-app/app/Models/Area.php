<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['parent_id', 'department_id', 'code', 'qr_token', 'name', 'type', 'description', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function parent() { return $this->belongsTo(Area::class, 'parent_id'); }
    public function children() { return $this->hasMany(Area::class, 'parent_id'); }
    public function department() { return $this->belongsTo(Department::class); }
    public function incidents() { return $this->hasMany(Incident::class); }
}
