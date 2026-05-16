<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppNotification extends Model
{
    protected $fillable = [
        'type',
        'title',
        'body',
        'project_record_id',
        'login_log_id',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function projectRecord(): BelongsTo
    {
        return $this->belongsTo(ProjectRecord::class);
    }

    public function loginLog(): BelongsTo
    {
        return $this->belongsTo(LoginLog::class);
    }
}
