<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomsNotification extends Model
{
    protected $table = 'notifications';
    protected $fillable = ['user_id', 'title', 'message', 'url', 'is_read'];
    protected function casts(): array { return ['is_read' => 'boolean']; }
    public function user() { return $this->belongsTo(User::class); }
}
