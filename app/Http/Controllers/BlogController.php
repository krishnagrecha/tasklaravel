<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BlogAuthor;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('author')->latest()->paginate(5);
        return view('blog.index', compact('blogs'));
    }

    public function create()
    {
        $authors = BlogAuthor::all();
        return view('blog.create', compact('authors'));
    }

    public function store(Request $request)
    {
        $blog = new Blog;

        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file');
            $filename = time() . '_' . $image->getClientOriginalName();

            if (!file_exists(public_path('images/blogs'))) {
                mkdir(public_path('images/blogs'), 0777, true);
            }

            $image->move(public_path('images/blogs'), $filename);

            $imagePath = 'images/blogs/' . $filename;
            $blog->image_file = $imagePath;
        }

        $blog->name = $request->name;
        $blog->blog_author_id = $request->blog_author_id;
        $blog->pageslug = $request->pageslug;
        $blog->pagetitle = $request->pagetitle;
        $blog->metadesc = $request->metadesc;
        $blog->active = $request->active ? 1 : 0;

        $blog->save();

        return redirect()->route('blogs.index');
    }

    public function show($id)
    {
        $blog = Blog::find($id);
        return view('blog.show', compact('blog'));
    }

    public function edit($id)
    {
        $blog = Blog::find($id);
        $authors = BlogAuthor::all();

        return view('blog.edit', compact('blog', 'authors'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::find($id);

        $imagePath = $blog->image_file; 

        if ($request->hasFile('image')) {
            if ($blog->image_file && file_exists(public_path($blog->image_file))) {
                unlink(public_path($blog->image_file));
            }

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();

            if (!file_exists(public_path('images/blogs'))) {
                mkdir(public_path('images/blogs'), 0777, true);
            }

            $image->move(public_path('images/blogs'), $filename);
            $imagePath = 'images/blogs/' . $filename;
        }

        $blog->name = $request->name;
        $blog->blog_author_id = $request->blog_author_id;
        $blog->pageslug = $request->pageslug;
        $blog->pagetitle = $request->pagetitle;
        $blog->metadesc = $request->metadesc;
        $blog->image_file = $imagePath;
        $blog->active = $request->active ? 1 : 0;

        $blog->save();

        return redirect()->route('blogs.index');
    }

    public function destroy($id)
    {
        
    }
}
