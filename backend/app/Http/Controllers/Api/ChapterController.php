<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chapter;

class ChapterController extends Controller
{
    public function show($id)
    {
        $chapter = Chapter::with('book')->findOrFail($id);

        return response()->json($chapter);
    }

    public function verses($chapterId)
    {
        $chapter = Chapter::findOrFail($chapterId);
        $verses = $chapter->verses()->ordered()->get();

        return response()->json([
            'chapter' => $chapter,
            'verses' => $verses,
        ]);
    }
}
