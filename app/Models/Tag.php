<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'active'];


    public function works()
    {
        return $this->belongsToMany(Work::class, 'work_tags', 'work_id', 'tag_id');
    }
}
