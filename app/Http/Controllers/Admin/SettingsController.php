<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\Degree;

class SettingsController extends Controller
{
    /**
     * Show system settings
     */
    public function index()
    {
        // Hardcoded pass mark
        $passMark = 10;

        // Fetch existing scoring data
        $skills = Skill::orderBy('name')->get();
        $degrees = Degree::orderBy('name')->get();

        return view('admin.settings.index', compact(
            'passMark',
            'skills',
            'degrees'
        ));
    }

    /**
     * Update skill & degree points
     */
    public function update(Request $request)
    {
        // 🔹 Update Skills Points
        if ($request->has('skills')) {
            foreach ($request->skills as $id => $points) {
                Skill::where('id', $id)->update([
                    'points' => (int) $points
                ]);
            }
        }

        // 🔹 Update Degree Points
        if ($request->has('degrees')) {
            foreach ($request->degrees as $id => $points) {
                Degree::where('id', $id)->update([
                    'points' => (int) $points
                ]);
            }
        }

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Settings updated successfully');
    }
}
