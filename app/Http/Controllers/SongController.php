<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function store(Request $request, Album $album)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'track_number' => ['required', 'integer', 'min:1'],
            'duration' => ['required', 'string', 'max:10'],
        ]);

        $album->songs()->create($validated);

        return redirect()->route('albums.show', $album)
            ->with('success', 'Música adicionada ao álbum!');
    }

    public function edit(Song $song)
    {
        return view('songs.edit', compact('song'));
    }

    public function update(Request $request, Song $song)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'track_number' => ['required', 'integer', 'min:1'],
            'duration' => ['required', 'string', 'max:10'],
        ]);

        $song->update($validated);

        return redirect()->route('albums.show', $song->album_id)
            ->with('success', 'Música atualizada com sucesso!');
    }

    public function destroy(Song $song)
    {
        $albumId = $song->album_id;
        $song->delete();

        return redirect()->route('albums.show', $albumId)
            ->with('success', 'Música removida do álbum!');
    }
}