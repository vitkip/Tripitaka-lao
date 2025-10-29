<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['collection.pitaka', 'subCollection']);

        // Filter by collection
        if ($request->has('collection_id')) {
            $query->where('collection_id', $request->collection_id);
        }

        // Filter by language
        if ($request->has('language')) {
            $query->where('language', $request->language);
        }

        // Search
        if ($request->has('search')) {
            $query->search($request->search);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'order_number');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 20);
        $books = $query->paginate($perPage);

        return response()->json($books);
    }

    public function show($id)
    {
        $book = Book::with([
            'collection.pitaka',
            'subCollection',
            'chapters' => function ($query) {
                $query->ordered();
            }
        ])->findOrFail($id);

        return response()->json($book);
    }

    public function popular(Request $request)
    {
        $limit = $request->get('limit', 10);
        $books = Book::with(['collection.pitaka'])
                     ->popular($limit)
                     ->get();

        return response()->json($books);
    }

    public function recent(Request $request)
    {
        $limit = $request->get('limit', 10);
        $books = Book::with(['collection.pitaka'])
                     ->recent($limit)
                     ->get();

        return response()->json($books);
    }

    public function chapters($bookId)
    {
        $book = Book::findOrFail($bookId);
        $chapters = $book->chapters()->ordered()->get();

        return response()->json($chapters);
    }
}
