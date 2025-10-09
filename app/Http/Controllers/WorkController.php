<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Work;
use App\Models\Tag;

class WorkController extends Controller
{
    
    public function index()
    {
        $works = Work::all();
        return view('works.index', compact('works'));
    }

    
    public function create()
    {
        $tags = Tag::all();
        return view('works.create', compact('tags'));
    }

    
    public function store(Request $request)
    {
        // dd($request);
        // $tags = Tag::all();
        $works = Work::create([
            'name' => $request->input('name'),
            'active' => $request->input('active'),
        ]);
      
        if ($request->has('tags')) {
            $works->tags()->attach($request->tags);
        }
        
        return redirect()->route('works.index');
    }

   
    public function show(Work $work) 
    {
       
        return view('works.show', compact('work'));
    }

   
    public function edit(Work $work) 
    {
        $tags = Tag::all();
        
        return view('works.edit', compact('tags', 'work'));
    }

    public function update(Request $request, Work $work)
    {
        $data = $request->only(['name', 'active']);
        
        $work->update($data);

        
        $work->tags()->sync($request->input('tags', []));

        return redirect()->route('works.index');
    }

    
    public function destroy(string $id) {}
}
