<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Http\Requests\StoreMusicRequest;
use App\Http\Requests\UpdateMusicRequest;
use App\Models\Music;

class MusicController extends Controller
{
    public function index()
    {
        $music = Music::all();
        return view('music.index', compact('music'));
    }
    public function create()
    {
        return view('music.create');
    }

    public function store(StoreMusicRequest $request)
    {
        Music::create($request->all());

        return redirect('/music')->with('success', 'Music added successfully');
    }

    public function edit($id)
    {
        $music = Music::findOrFail($id);
        return view('music.edit', compact('music'));
    }

    public function update(UpdateMusicRequest $request, $id) 
    {
        $music = Music::findOrFail($id);
        $music->update($request->only(['name','artist','genre']));

        return redirect('/music')->with('success', 'Music updated successfully');
    }

    public function destroy($id) 
    {
        Music::destroy($id);
        return redirect('/music')->with('success', 'Music deleted successfully');
    }
}
