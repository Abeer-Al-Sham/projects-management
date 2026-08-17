<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

  protected $fillable = [
        'team_id', 
        'name', 
        'description', 
        'status', 
        'due_date', 
        'created_by_user_id'
  ];
    protected $casts = [
        'due_date' => 'date',
    ];
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
    public function user()
{
    return $this->belongsTo(User::class);
}


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function users()
    {
    return $this->belongsToMany(User::class, 'project_user');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }


    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

        /**
     * Scope a query to only include active projects.
     */
        public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
