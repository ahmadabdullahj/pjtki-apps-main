<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method', 'group']);
        $group = $request->input('group', 'general');

        foreach ($data as $key => $value) {
            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('settings', 'public');
                Setting::updateOrCreate(
                    ['key' => $key], 
                    ['value' => $path, 'type' => 'image', 'group' => 'appearance']
                );
            } else {
                Setting::updateOrCreate(
                    ['key' => $key], 
                    ['value' => $value, 'type' => 'text', 'group' => $group]
                );
            }
        }

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
