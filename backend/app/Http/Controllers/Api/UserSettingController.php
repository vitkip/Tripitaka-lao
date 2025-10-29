<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserSettingController extends Controller
{
    public function show(Request $request)
    {
        $settings = $request->user()->settings;

        return response()->json($settings);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'font_size' => 'nullable|integer|min:14|max:24',
            'font_family' => 'nullable|string|in:Noto Sans Lao,Phetsarath,Saysettha',
            'theme' => 'nullable|string|in:light,dark,sepia',
            'auto_bookmark' => 'nullable|boolean',
            'show_pali' => 'nullable|boolean',
            'notification_enabled' => 'nullable|boolean',
        ]);

        $settings = $request->user()->settings;
        $settings->update($validated);

        return response()->json([
            'message' => 'Settings updated successfully',
            'settings' => $settings,
        ]);
    }
}
