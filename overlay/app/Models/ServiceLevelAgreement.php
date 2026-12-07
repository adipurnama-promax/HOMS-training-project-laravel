<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceLevelAgreement extends Model
{
    protected $table = 'slas';
    protected $fillable = ['name', 'response_minutes', 'resolution_minutes', 'description'];
    public function categories() { return $this->hasMany(Category::class, 'sla_id'); }
}
