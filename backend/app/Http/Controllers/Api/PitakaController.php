<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PitakaCategory;
use App\Models\Collection;

class PitakaController extends Controller
{
    public function index()
    {
        $pitakas = PitakaCategory::with(['collections' => function ($query) {
            $query->ordered();
        }])->ordered()->get();

        return response()->json($pitakas);
    }

    public function show($id)
    {
        $pitaka = PitakaCategory::with(['collections' => function ($query) {
            $query->ordered()->withCount('books');
        }])->findOrFail($id);

        return response()->json($pitaka);
    }

    public function collections()
    {
        $collections = Collection::with('pitaka')->ordered()->get();

        return response()->json($collections);
    }

    public function collectionShow($id)
    {
        $collection = Collection::with([
            'pitaka',
            'subCollections' => function ($query) {
                $query->ordered();
            }
        ])->findOrFail($id);

        return response()->json($collection);
    }
}
