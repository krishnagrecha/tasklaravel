<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $table='blogs';
    protected $fillable = ['name','pageslug','pagetitle','metadesc','image_file','active', 'blog_author_id'];

    public function author()
    {
        return $this->belongsTo(BlogAuthor::class, 'blog_author_id')->withDefault(['name' => 'No Author']);
    }
}
