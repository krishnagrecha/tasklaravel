<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{

    public function index()
    {
        $tags = Tag::all();
        return view('tags.index', compact('tags'));
    }


    public function create()
    {
        return view('tags.create');
    }


    public function store(Request $request)
    {
        Tag::create($request->all());
        return redirect()->route('tags.index');
    }



    public function show(string $id)
    {
        $tags = Tag::findOrFail($id);
        return view('tags.show', compact('tags'));
    }


    public function edit(string $id)
    {
        $tags = Tag::findOrFail($id);
        return view('tags.edit', compact('tags'));
    }


    public function update(Request $request, string $id) {
        $tags = Tag::find($id);
        $tags->name = $request->name;
        $tags->active = $request->active;
        $tags->save();
        return redirect()->route('tags.index');
    }


    public function destroy(string $id) {
        
    }
}
