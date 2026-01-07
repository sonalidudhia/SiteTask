<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin Builder<self>
 */
class TaskAttachment extends Model
{
    protected $fillable = ['task_id', 'file_path', 'original_name', 'mime_type', 'file_size'];

    /**
     * Get the task this attachment belongs to.
     *
     * @return BelongsTo<Task>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
