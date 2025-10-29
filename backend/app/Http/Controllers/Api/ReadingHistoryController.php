<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;

class ReadingHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ReadingHistory::with(['book', 'chapter', 'verse'])
                                ->byUser($request->user()->id);

        if ($request->has('status')) {
            if ($request->status === 'in_progress') {
                $query->inProgress();
            } elseif ($request->status === 'completed') {
                $query->completed();
            }
        }

        $history = $query->recent(100)->get();

        return response()->json($history);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'chapter_id' => 'nullable|exists:chapters,id',
            'verse_id' => 'nullable|exists:verses,id',
            'last_position' => 'nullable|integer',
            'progress_percent' => 'nullable|numeric|min:0|max:100',
            'reading_time' => 'nullable|integer|min:0',
        ]);

        $history = ReadingHistory::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'book_id' => $validated['book_id'],
            ],
            [
                'chapter_id' => $validated['chapter_id'] ?? null,
                'verse_id' => $validated['verse_id'] ?? null,
                'last_position' => $validated['last_position'] ?? null,
                'progress_percent' => $validated['progress_percent'] ?? 0,
                'reading_time' => $validated['reading_time'] ?? 0,
                'last_read_at' => now(),
            ]
        );

        $history->load(['book', 'chapter', 'verse']);

        return response()->json([
            'message' => 'Reading progress saved successfully',
            'history' => $history,
        ]);
    }

    public function show($bookId)
    {
        $history = ReadingHistory::with(['book', 'chapter', 'verse'])
                                  ->byUser(request()->user()->id)
                                  ->byBook($bookId)
                                  ->first();

        if (!$history) {
            return response()->json([
                'message' => 'No reading history found',
                'history' => null,
            ]);
        }

        return response()->json($history);
    }

    public function stats(Request $request)
    {
        $userId = $request->user()->id;

        $stats = [
            'total_books_read' => ReadingHistory::byUser($userId)->count(),
            'completed_books' => ReadingHistory::byUser($userId)->completed()->count(),
            'in_progress_books' => ReadingHistory::byUser($userId)->inProgress()->count(),
            'total_reading_time' => ReadingHistory::byUser($userId)->sum('reading_time'),
            'recent_reads' => ReadingHistory::with('book')
                                           ->byUser($userId)
                                           ->recent(5)
                                           ->get(),
        ];

        return response()->json($stats);
    }
}
