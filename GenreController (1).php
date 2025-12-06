<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    // GET /api/genres
    public function index()
    {
        return response()->json(Genre::all());
    }

    // GET /api/genres/{id}
    public function show($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }

        return response()->json($genre);
    }

    // POST /api/genres
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $genre = Genre::create($request->all());
        return response()->json($genre, 201);
    }

    // PUT /api/genres/{id}
    public function update(Request $request, $id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $genre->update($request->all());
        return response()->json($genre);
    }

    // DELETE /api/genres/{id}
    public function destroy($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }

        $genre->delete();
        return response()->json(['message' => 'Genre berhasil dihapus']);
    }
}
