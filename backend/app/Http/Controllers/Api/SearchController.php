<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Verse;
use App\Models\Book;
use App\Models\SearchLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $validated = $request->validate([
            'q' => 'required|string|min:2',
            'type' => 'nullable|in:content,title,both',
            'pitaka_id' => 'nullable|exists:pitaka_categories,id',
            'collection_id' => 'nullable|exists:collections,id',
            'language' => 'nullable|in:lo,pali,en',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = $validated['q'];
        $type = $validated['type'] ?? 'both';
        $perPage = $validated['per_page'] ?? 20;

        $results = [];

        // Search in book titles
        if (in_array($type, ['title', 'both'])) {
            $bookQuery = Book::with(['collection.pitaka']);

            if (isset($validated['collection_id'])) {
                $bookQuery->where('collection_id', $validated['collection_id']);
            }

            $books = $bookQuery->search($query)->limit(10)->get();

            if ($books->isNotEmpty()) {
                $results['books'] = $books;
            }
        }

        // Search in verses (content)
        if (in_array($type, ['content', 'both'])) {
            $verseQuery = Verse::with(['chapter.book.collection.pitaka'])
                               ->search($query);

            if (isset($validated['collection_id'])) {
                $verseQuery->whereHas('chapter.book', function ($q) use ($validated) {
                    $q->where('collection_id', $validated['collection_id']);
                });
            }

            $verses = $verseQuery->paginate($perPage);

            if ($verses->isNotEmpty()) {
                $results['verses'] = $verses;
            }
        }

        // Log search
        if ($request->user()) {
            SearchLog::create([
                'user_id' => $request->user()->id,
                'search_query' => $query,
                'results_count' => count($results),
                'search_date' => now(),
            ]);
        }

        return response()->json([
            'query' => $query,
            'results' => $results,
        ]);
    }

    public function suggestions(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $books = Book::where('title_lo', 'like', "%{$query}%")
                     ->orWhere('title_pali', 'like', "%{$query}%")
                     ->limit(5)
                     ->get(['id', 'title_lo', 'title_pali']);

        return response()->json($books);
    }

    public function popularSearches()
    {
        $searches = SearchLog::popularSearches(10)->get();

        return response()->json($searches);
    }
}
