<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Task extends Model
{
 use HasFactory;

  protected $fillable = [
        'project_id',
        'assigned_to_user_id',
        'name',
        'description',
        'status',
        'priority',
        'due_date',];

        
    protected $casts = [
    'due_date' => 'datetime',
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
];
    

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');}


        
        public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            default => ucfirst($this->status),
        };
    }
        public function getFormattedDueDateAttribute(): ?string
    {
        return $this->due_date
            ? Carbon::parse($this->due_date)->format('d M Y')
            : null;
    }
    
    /**
     * Scope a query to only include overdue tasks that are not completed.
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                    ->where('status', '!=', 'completed');
    }
}
