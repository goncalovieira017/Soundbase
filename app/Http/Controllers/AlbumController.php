<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Cloudinary\Cloudinary;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $query = Album::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('artist', 'like', "%{$search}%");
            });
        }

        if ($request->filled('genre')) {
            $query->where('genre', $request->input('genre'));
        }

        $albums = $query->latest()->get();
        $genres = Album::select('genre')->distinct()->pluck('genre');

        return view('albums.index', compact('albums', 'genres'));
    }

    public function create()
    {
        return view('albums.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'release_year' => ['required', 'integer', 'min:1900', 'max:2030'],
            'genre' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'cover' => ['required', 'image', 'max:4096'],
        ]);

        $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));
        $upload = $cloudinary->uploadApi()->upload($request->file('cover')->getRealPath(), [
            'folder' => 'soundbase_covers',
        ]);

        Album::create([
            'title' => $validated['title'],
            'artist' => $validated['artist'],
            'release_year' => $validated['release_year'],
            'genre' => $validated['genre'],
            'description' => $validated['description'],
            'cover_url' => $upload['secure_url'],
        ]);

        return redirect()->route('albums.index')
            ->with('success', 'Álbum criado com sucesso!');
    }

    public function show(Album $album)
    {
        $album->load('songs');
        return view('albums.show', compact('album'));
    }

    public function edit(Album $album)
    {
        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'release_year' => ['required', 'integer', 'min:1900', 'max:2030'],
            'genre' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'cover' => ['nullable', 'image', 'max:4096'],
        ]);

        $coverUrl = $album->cover_url;

        if ($request->hasFile('cover')) {
            $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));
            $upload = $cloudinary->uploadApi()->upload($request->file('cover')->getRealPath(), [
                'folder' => 'soundbase_covers',
            ]);
            $coverUrl = $upload['secure_url'];
        }

        $album->update([
            'title' => $validated['title'],
            'artist' => $validated['artist'],
            'release_year' => $validated['release_year'],
            'genre' => $validated['genre'],
            'description' => $validated['description'],
            'cover_url' => $coverUrl,
        ]);

        return redirect()->route('albums.show', $album)
            ->with('success', 'Álbum atualizado com sucesso!');
    }

    public function destroy(Album $album)
    {
        $album->delete();

        return redirect()->route('albums.index')
            ->with('success', 'Álbum eliminado com sucesso!');
    }
}