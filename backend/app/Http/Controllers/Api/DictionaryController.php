<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaliDictionary;
use Illuminate\Http\Request;

class DictionaryController extends Controller
{
    public function search(Request $request)
    {
        $word = $request->get('word', '');

        if (strlen($word) < 2) {
            return response()->json([]);
        }

        $results = PaliDictionary::search($word)->limit(20)->get();

        return response()->json($results);
    }

    public function show($id)
    {
        $word = PaliDictionary::findOrFail($id);

        return response()->json($word);
    }

    public function exact(Request $request)
    {
        $word = $request->get('word', '');

        if (empty($word)) {
            return response()->json(null);
        }

        $result = PaliDictionary::exact($word)->first();

        return response()->json($result);
    }
}
