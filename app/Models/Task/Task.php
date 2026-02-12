<?php

namespace App\Models\Task;

use Illuminate\Database\Eloquent\Model;
use App\Concerns\Auditable;
use SoftDeletes;

class Task extends Model {
    use Auditable;
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'assigned_to',
        'status',
        'priority',
        'start_date',
        'due_date',
        'completed_at',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
