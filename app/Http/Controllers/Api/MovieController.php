<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MovieController extends Controller {

    public function index(Request $request): JsonResponse {
        $query = Movie::with('characters');

        if ($request->filled('classification')) {
            $query->where('classification', $request->classification);
        }
        if ($request->boolean('series_only')) {
            $query->whereNotNull('season');
        }
        if ($request->boolean('movies_only')) {
            $query->whereNull('season');
        }

        $movies = $query->orderBy('release_date', 'desc')->get();
        return response()->json(['status' => 'success', 'data' => $movies]);
    }

    public function store(Request $request): JsonResponse {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'classification' => ['required', Rule::in([
                'action','drama','comedy','horror','suspense',
                'sci-fi','fantasy','animation','documentary','romance','thriller'
            ])],
            'release_date'   => 'required|date',
            'review'         => 'nullable|string',
            'season'         => 'nullable|integer|min:1',
        ]);

        $movie = Movie::create($validated);
        return response()->json(['status' => 'success', 'data' => $movie->load('characters')], 201);
    }

    public function show(Movie $movie): JsonResponse {
        return response()->json(['status' => 'success', 'data' => $movie->load('characters')]);
    }

    public function update(Request $request, Movie $movie): JsonResponse {
        $validated = $request->validate([
            'name'           => 'sometimes|string|max:255',
            'classification' => ['sometimes', Rule::in([
                'action','drama','comedy','horror','suspense',
                'sci-fi','fantasy','animation','documentary','romance','thriller'
            ])],
            'release_date'   => 'sometimes|date',
            'review'         => 'nullable|string',
            'season'         => 'nullable|integer|min:1',
        ]);

        $movie->update($validated);
        return response()->json(['status' => 'success', 'data' => $movie->load('characters')]);
    }

    public function destroy(Movie $movie): JsonResponse {
        $movie->delete();
        return response()->json(['status' => 'success', 'message' => 'Movie/Series deleted.']);
    }
}