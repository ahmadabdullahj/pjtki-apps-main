<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuccessStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuccessStoryController extends Controller
{
    public function index()
    {
        $stories = SuccessStory::orderBy('order')->get();
        return view('admin.success-stories.index', compact('stories'));
    }

    public function create()
    {
        return view('admin.success-stories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'testimonial' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
            'order' => 'integer'
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('success-stories', 'public');
            $data['photo'] = $path;
        }

        SuccessStory::create($data);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Kisah sukses berhasil ditambahkan.');
    }

    public function edit(SuccessStory $successStory)
    {
        return view('admin.success-stories.edit', compact('successStory'));
    }

    public function update(Request $request, SuccessStory $successStory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'testimonial' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
            'order' => 'integer'
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($successStory->photo) {
                Storage::disk('public')->delete($successStory->photo);
            }
            
            $path = $request->file('photo')->store('success-stories', 'public');
            $data['photo'] = $path;
        }

        $successStory->update($data);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Kisah sukses berhasil diperbarui.');
    }

    public function destroy(SuccessStory $successStory)
    {
        if ($successStory->photo) {
            Storage::disk('public')->delete($successStory->photo);
        }
        
        $successStory->delete();

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Kisah sukses berhasil dihapus.');
    }
}