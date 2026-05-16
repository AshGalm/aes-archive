<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectImage extends Model
{
    protected $fillable = [
        'project_record_id',
        'original_name',
        'file_path',
    ];

    public function projectRecord(): BelongsTo
    {
        return $this->belongsTo(ProjectRecord::class);
    }
}
