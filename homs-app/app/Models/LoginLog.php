<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    public $timestamps = false;
    protected $fillable = ['user_id', 'ip_address', 'user_agent', 'login_at', 'logout_at'];
    protected function casts(): array { return ['login_at' => 'datetime', 'logout_at' => 'datetime']; }
}
