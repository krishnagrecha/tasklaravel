<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'active'];

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'work_tags', 'work_id', 'tag_id');
    }
}
