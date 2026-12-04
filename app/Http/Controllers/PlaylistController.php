<?php

namespace App\Http\Controllers;

use App\Models\Song;

class PlaylistController extends Controller
{
    public function index()
    {
        $songs = auth()->user()->playlist()->with('album')->get();
        return view('playlist.index', compact('songs'));
    }

    public function store(Song $song)
    {
        auth()->user()->playlist()->syncWithoutDetaching([$song->id]);

        return redirect()->back()
            ->with('success', "'{$song->title}' adicionada à tua playlist!");
    }

    public function destroy(Song $song)
    {
        auth()->user()->playlist()->detach($song->id);

        return redirect()->back()
            ->with('success', "'{$song->title}' removida da tua playlist!");
    }
}
