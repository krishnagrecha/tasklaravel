<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class WorkTag extends Pivot
{
    protected $table = 'work_tags'; 

    protected $fillable = ['work_id', 'tag_id'];

    public $timestamps = false; 
}