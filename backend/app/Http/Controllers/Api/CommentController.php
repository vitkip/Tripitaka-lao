<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request, $bookId)
    {
        $query = Comment::with(['user', 'replies.user'])
                        ->byBook($bookId)
                        ->rootComments()
                        ->approved();

        if ($request->has('chapter_id')) {
            $query->byChapter($request->chapter_id);
        }

        $sortBy = $request->get('sort', 'recent');
        if ($sortBy === 'popular') {
            $query->popular();
        } else {
            $query->recent();
        }

        $comments = $query->paginate(20);

        return response()->json($comments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'chapter_id' => 'nullable|exists:chapters,id',
            'verse_id' => 'nullable|exists:verses,id',
            'parent_comment_id' => 'nullable|exists:comments,id',
            'content' => 'required|string|min:3',
        ]);

        $comment = Comment::create([
            'user_id' => $request->user()->id,
            'is_approved' => $request->user()->isAdmin() || $request->user()->isEditor(),
            ...$validated,
        ]);

        $comment->load('user');

        return response()->json([
            'message' => 'Comment created successfully',
            'comment' => $comment,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $comment = Comment::where('id', $id)
                          ->where('user_id', $request->user()->id)
                          ->firstOrFail();

        $validated = $request->validate([
            'content' => 'required|string|min:3',
        ]);

        $comment->update($validated);

        return response()->json([
            'message' => 'Comment updated successfully',
            'comment' => $comment,
        ]);
    }

    public function destroy($id)
    {
        $comment = Comment::where('id', $id)
                          ->where('user_id', request()->user()->id)
                          ->firstOrFail();

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully',
        ]);
    }

    public function like(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        $comment->increment('likes_count');

        return response()->json([
            'message' => 'Comment liked',
            'likes_count' => $comment->likes_count,
        ]);
    }

    // Admin methods
    public function approve($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->update(['is_approved' => true]);

        return response()->json([
            'message' => 'Comment approved successfully',
        ]);
    }

    public function pending()
    {
        $comments = Comment::with(['user', 'book'])
                           ->pending()
                           ->recent()
                           ->paginate(20);

        return response()->json($comments);
    }
}
