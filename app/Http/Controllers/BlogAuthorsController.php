<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogAuthor;
use Illuminate\Support\Facades\Storage;

class BlogAuthorsController extends Controller
{
    public function index()
    {
        $authors = BlogAuthor::latest()->paginate(5);
        return view('blogauthor.index', compact('authors'));
    }

    public function create()
    {
        $authors = BlogAuthor::all();
        return view('blogauthor.create', compact('authors'));
    }

    public function store(Request $request)
    {
        $author = new BlogAuthor;
        
        

        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file');
            $filename = time() . '_' . $image->getClientOriginalName();

            if (!file_exists(public_path('images/blogauthors'))) {
                mkdir(public_path('images/blogauthors'), 0777, true);
            }

            $image->move(public_path('images/blogauthors'), $filename);

            $imagePath = 'images/blogauthors/' . $filename;
            $author->image_file = $imagePath;
        }

        $author->name = $request->name;
        $author->email = $request->email;

        $author->description = $request->description;
        $author->active = $request->active ? 1 : 0;

        $author->save();

        return redirect()->route('blogsauthors.index');
    }

    public function show($id)
    {
        $author = BlogAuthor::find($id);
        return view('blogauthor.show', compact('author'));
    }

    public function edit($id)
    {
        $author = BlogAuthor::find($id);
        return view('blogauthor.edit', compact('author'));
    }

    public function update(Request $request, $id)
    {
        $author = BlogAuthor::find($id);

        $imagePath = $author->image_file;

        if ($request->hasFile('image_file')) {
            if ($author->image_file && file_exists(public_path($author->image_file))) {
                unlink(public_path($author->image_file));
            }

            $image = $request->file('image_file');
            $filename = time() . '_' . $image->getClientOriginalName();

            if (!file_exists(public_path('images/blogauthors'))) {
                mkdir(public_path('images/blogauthors'), 0777, true);
            }

            $image->move(public_path('images/blogauthors'), $filename);
            $imagePath = 'images/blogauthors/' . $filename;
        }
        $author->name = $request->name;
        $author->email = $request->email;
        $author->image_file = $imagePath;
        $author->description = $request->description;
        $author->active = $request->active ? 1 : 0;

        $author->save();

        return redirect()->route('blogsauthors.index');
    }

    public function destroy($id) {}
}
