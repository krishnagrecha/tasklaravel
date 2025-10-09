<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    
    public function index()
    {
        $videos = Video::all();
        return view('video.index', compact('videos'));
    }

   
    public function create()
    {
        return view('video.create');
    }

    
    public function store(Request $request)
    {
        $video = new Video();
        $video->title = $request->title;
        $video->description = $request->description;
        $video->photo = $request->photo;
        $video->video_tag = $request->video_tag;
        $video->active = $request->active;
        $video->save();

        return redirect()->route('videos.index');
    }

   
    public function show(string $id)
    {
        $video = Video::find($id);
        return view('video.show', compact('video'));
    }

    
    public function edit(string $id)
    {
        $video = Video::find($id);
        return view('video.edit', compact('video'));
    }

    
    public function update(Request $request, string $id)
    {
        $video = Video::find($id);
        $video->title = $request->title;
        $video->description = $request->description;
        $video->url = $request->url;
        $video->active = $request->active;
        $video->save();

        return redirect()->route('videos.index');
    }

    
    public function destroy(string $id)
    {
        
    }
}
