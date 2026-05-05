<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index()
    {
        return Character::with('movies')->get();
    }

    public function store(Request $request)
    {
        $character = Character::create($request->all());
        return response()->json($character, 201);
    }

    public function show($id)
    {
        return Character::with('movies')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $character = Character::findOrFail($id);
        $character->update($request->all());
        return response()->json($character);
    }

    public function destroy($id)
    {
        Character::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }

    public function attachMovie(Request $request, $id)
    {
        $character = Character::findOrFail($id);
        // return $request->all();

        $character->movies()->attach($request->movie_id);

        return response()->json(['message' => 'Movie linked']);
    }
}