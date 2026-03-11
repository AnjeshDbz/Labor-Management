<?php

namespace App\Http\Controllers;

use App\Models\ThemeSetting;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        $settings = ThemeSetting::first() ?? new ThemeSetting();
        return view('theme.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'primary_color' => 'required|string|max:7',
            'sidebar_color' => 'required|string|in:light,dark',
            'font_size' => 'required|string|in:small,medium,large',
            'font_family' => 'required|string|max:255',
            'layout_mode' => 'required|string|in:light,dark',
        ]);

        $settings = ThemeSetting::first();
        if (!$settings) {
            $settings = new ThemeSetting();
        }

        $settings->fill($request->all());
        $settings->save();

        return redirect()->back()->with('success', 'Theme settings updated successfully.');
    }
}
