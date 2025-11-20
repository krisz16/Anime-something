<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anime;

class AnimeController extends Controller
{
    public function index()
    {
        $animes = Anime::paginate(12);
        return view('animes.index', compact('animes'));
    }

    public function create()
    {
        return view('animes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'english_title' => 'required|string|max:255',
            'japanese_title' => 'required|string|max:255',
            'release_date' => 'required|date',
            'poster' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
            'description' => 'required|string',
            'rating' => 'required|numeric|min:1|max:10',
        ]);

        $posterPath = $request->file('poster')->store('posters', 'public');

        Anime::create([
            'english_title' => $request->english_title,
            'japanese_title' => $request->japanese_title,
            'release_date' => $request->release_date,
            'poster_path' => $posterPath,
            'description' => $request->description,
            'rating' => $request->rating,
        ]);

        return redirect()->route('animes.index')->with('success', 'Anime created successfully!');
    }

    public function destroy(Anime $anime)
    {
        $anime->delete();

        return redirect()->route('animes.index')->with('success', 'Anime deleted successfully!');
    }
}
