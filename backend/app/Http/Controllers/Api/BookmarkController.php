<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function index(Request $request)
    {
        $bookmarks = Bookmark::with(['book', 'chapter', 'verse'])
                             ->byUser($request->user()->id)
                             ->recent(100)
                             ->get();

        return response()->json($bookmarks);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'chapter_id' => 'nullable|exists:chapters,id',
            'verse_id' => 'nullable|exists:verses,id',
            'note' => 'nullable|string',
        ]);

        $bookmark = Bookmark::create([
            'user_id' => $request->user()->id,
            ...$validated,
        ]);

        $bookmark->load(['book', 'chapter', 'verse']);

        return response()->json([
            'message' => 'Bookmark created successfully',
            'bookmark' => $bookmark,
        ], 201);
    }

    public function destroy($id)
    {
        $bookmark = Bookmark::where('id', $id)
                            ->where('user_id', request()->user()->id)
                            ->firstOrFail();

        $bookmark->delete();

        return response()->json([
            'message' => 'Bookmark deleted successfully',
        ]);
    }

    public function update(Request $request, $id)
    {
        $bookmark = Bookmark::where('id', $id)
                            ->where('user_id', $request->user()->id)
                            ->firstOrFail();

        $validated = $request->validate([
            'note' => 'nullable|string',
        ]);

        $bookmark->update($validated);

        return response()->json([
            'message' => 'Bookmark updated successfully',
            'bookmark' => $bookmark,
        ]);
    }
}
