<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingsController extends Controller
{
    public function index()
    {
        $colors = [
            'normal' => Setting::get('color_normal', 'bg-blue-300'),
            'high' => Setting::get('color_high', 'bg-orange-300'),
            'urgent' => Setting::get('color_urgent', 'bg-red-400'),
        ];

        return Inertia::render('Settings/Index', [
            'colors' => $colors,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'color_normal' => 'required|string',
            'color_high' => 'required|string',
            'color_urgent' => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('settings.index')->with('success', 'Configurações salvas com sucesso!');
    }
}
