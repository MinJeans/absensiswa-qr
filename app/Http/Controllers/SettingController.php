<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $lateThreshold = Setting::where('key', 'late_threshold')->first();
        $lateThresholdValue = $lateThreshold ? $lateThreshold->value : '07:30';

        return view('settings.edit', compact('lateThresholdValue'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'late_threshold' => 'required|date_format:H:i',
        ]);

        Setting::updateOrCreate(
            ['key' => 'late_threshold'],
            ['value' => $request->late_threshold]
        );

        return back()->with('success', 'Batas waktu keterlambatan berhasil diperbarui!');
    }
}
