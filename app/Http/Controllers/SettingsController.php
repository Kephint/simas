<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $data = [
            'active_academic_year_id' => Setting::get('active_academic_year_id'),
            'letter_prefix' => Setting::get('letter_prefix', 'SMK/ADM'),
            'letter_reset' => Setting::get('letter_reset', 'year'), // month|year|never
            'theme_primary' => Setting::get('theme_primary', '#0F5D4E'),
            'theme_accent' => Setting::get('theme_accent', '#F6A6D1'),
            'navbar_logo' => Setting::get('navbar_logo'),
            'years' => $years,
        ];
        return view('settings.index', $data);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'active_academic_year_id' => 'nullable|exists:academic_years,id',
            'letter_prefix' => 'required|string|max:50',
            'letter_reset' => 'required|in:month,year,never',
            'theme_primary' => 'required|string|max:20',
            'theme_accent' => 'required|string|max:20',
            'navbar_logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
        ]);

        Setting::put('active_academic_year_id', $validated['active_academic_year_id'] ?? null);
        Setting::put('letter_prefix', $validated['letter_prefix']);
        Setting::put('letter_reset', $validated['letter_reset']);
        Setting::put('theme_primary', $validated['theme_primary']);
        Setting::put('theme_accent', $validated['theme_accent']);

        if ($request->hasFile('navbar_logo')) {
            // delete old if stored under storage/
            $old = Setting::get('navbar_logo');
            if ($old && str_starts_with($old, 'storage/')) {
                $rel = substr($old, 8);
                Storage::disk('public')->delete($rel);
            }
            $path = $request->file('navbar_logo')->store('uploads/theme', 'public');
            $url = 'storage/' . $path;
            Setting::put('navbar_logo', $url);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function resetBranding(Request $request)
    {
        // Remove custom logo file if we stored it under storage/
        $old = Setting::get('navbar_logo');
        if ($old && str_starts_with($old, 'storage/')) {
            $rel = substr($old, 8);
            Storage::disk('public')->delete($rel);
        }
        // Reset values to defaults used in layout
        Setting::put('navbar_logo', null);
        Setting::put('theme_primary', '#0F5D4E');
        Setting::put('theme_accent', '#F6A6D1');

        return back()->with('success', 'Branding dikembalikan ke default.');
    }
}


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $data = [
            'active_academic_year_id' => Setting::get('active_academic_year_id'),
            'letter_prefix' => Setting::get('letter_prefix', 'SMK/ADM'),
            'letter_reset' => Setting::get('letter_reset', 'year'), // month|year|never
            'theme_primary' => Setting::get('theme_primary', '#0F5D4E'),
            'theme_accent' => Setting::get('theme_accent', '#F6A6D1'),
            'navbar_logo' => Setting::get('navbar_logo'),
            'years' => $years,
        ];
        return view('settings.index', $data);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'active_academic_year_id' => 'nullable|exists:academic_years,id',
            'letter_prefix' => 'required|string|max:50',
            'letter_reset' => 'required|in:month,year,never',
            'theme_primary' => 'required|string|max:20',
            'theme_accent' => 'required|string|max:20',
            'navbar_logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
        ]);

        Setting::put('active_academic_year_id', $validated['active_academic_year_id'] ?? null);
        Setting::put('letter_prefix', $validated['letter_prefix']);
        Setting::put('letter_reset', $validated['letter_reset']);
        Setting::put('theme_primary', $validated['theme_primary']);
        Setting::put('theme_accent', $validated['theme_accent']);

        if ($request->hasFile('navbar_logo')) {
            // delete old if stored under storage/
            $old = Setting::get('navbar_logo');
            if ($old && str_starts_with($old, 'storage/')) {
                $rel = substr($old, 8);
                Storage::disk('public')->delete($rel);
            }
            $path = $request->file('navbar_logo')->store('uploads/theme', 'public');
            $url = 'storage/' . $path;
            Setting::put('navbar_logo', $url);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function resetBranding(Request $request)
    {
        // Remove custom logo file if we stored it under storage/
        $old = Setting::get('navbar_logo');
        if ($old && str_starts_with($old, 'storage/')) {
            $rel = substr($old, 8);
            Storage::disk('public')->delete($rel);
        }
        // Reset values to defaults used in layout
        Setting::put('navbar_logo', null);
        Setting::put('theme_primary', '#0F5D4E');
        Setting::put('theme_accent', '#F6A6D1');

        return back()->with('success', 'Branding dikembalikan ke default.');
    }
}

