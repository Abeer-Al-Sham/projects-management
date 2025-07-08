<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
  use HasFactory;

  protected $fillable = [
        'path',
        'disk',
        'file_name',
        'file_size',
        'mime_type',
  ];
      public function attachable()
    {
        return $this->morphTo();
    }

    public function latestAttachment()
{
    return $this->morphOne(Attachment::class, 'attachable')->latestOfMany();
}

    public function uploader()
{
    $attachable = $this->attachable; 

    if ($attachable instanceof \App\Models\Project) {
        return $attachable->creator; 
    }

    if ($attachable instanceof \App\Models\Task) {
        return $attachable->assignedTo; 
    }

    if ($attachable instanceof \App\Models\Comment) {
        return $attachable->user;
    }

    return null;
}

}
