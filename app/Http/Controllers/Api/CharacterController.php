<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Character;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CharacterController extends Controller {

    public function index(Request $request): JsonResponse {
        $query = Character::with('movies');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('movie_id')) {
            $query->whereHas('movies', fn($q) => $q->where('movies.id', $request->movie_id));
        }

        return response()->json(['status' => 'success', 'data' => $query->get()]);
    }

    public function store(Request $request): JsonResponse {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'picture'     => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'movie_ids'   => 'nullable|array',
            'movie_ids.*' => 'integer|exists:movies,id',
        ]);

        if ($request->hasFile('picture')) {
            $validated['picture'] = $request->file('picture')
                ->store('characters', 'public');
        }

        $character = Character::create($validated);

        if (!empty($validated['movie_ids'])) {
            $character->movies()->sync($validated['movie_ids']);
        }

        return response()->json(['status' => 'success', 'data' => $character->load('movies')], 201);
    }

    public function show(Character $character): JsonResponse {
        return response()->json(['status' => 'success', 'data' => $character->load('movies')]);
    }

    public function update(Request $request, Character $character): JsonResponse {
        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'picture'     => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'movie_ids'   => 'nullable|array',
            'movie_ids.*' => 'integer|exists:movies,id',
        ]);

        if ($request->hasFile('picture')) {
            if ($character->picture) {
                Storage::disk('public')->delete($character->picture);
            }
            $validated['picture'] = $request->file('picture')
                ->store('characters', 'public');
        }

        $character->update($validated);

        if (array_key_exists('movie_ids', $validated)) {
            $character->movies()->sync($validated['movie_ids'] ?? []);
        }

        return response()->json(['status' => 'success', 'data' => $character->load('movies')]);
    }

    public function destroy(Character $character): JsonResponse {
        if ($character->picture) {
            Storage::disk('public')->delete($character->picture);
        }
        $character->delete();
        return response()->json(['status' => 'success', 'message' => 'Character deleted.']);
    }

    public function attachMovie(Request $request, Character $character): JsonResponse {
        $request->validate(['movie_id' => 'required|integer|exists:movies,id']);
        $character->movies()->syncWithoutDetaching([$request->movie_id]);
        return response()->json(['status' => 'success', 'data' => $character->load('movies')]);
    }

    public function detachMovie(Character $character, int $movieId): JsonResponse {
        $character->movies()->detach($movieId);
        return response()->json(['status' => 'success', 'data' => $character->load('movies')]);
    }
}