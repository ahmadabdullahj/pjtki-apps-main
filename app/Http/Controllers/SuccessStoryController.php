<?php

namespace App\Http\Controllers;

use App\Models\SuccessStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuccessStoryController extends Controller
{
    public function index()
    {
        $stories = SuccessStory::where('is_active', true)->get();
        return view('success-stories.index', compact('stories'));
    }

    public function create()
    {
        return view('success-stories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'location' => 'required',
            'duration' => 'required',
            'testimonial' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('success-stories', 'public');
            $data['image'] = $imagePath;
        }

        SuccessStory::create($data);

        return redirect()->route('success-stories.index')->with('success', 'Kisah sukses berhasil ditambahkan.');
    }

    public function edit(SuccessStory $successStory)
    {
        return view('success-stories.edit', compact('successStory'));
    }

    public function update(Request $request, SuccessStory $successStory)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'location' => 'required',
            'duration' => 'required',
            'testimonial' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($successStory->image) {
                Storage::disk('public')->delete($successStory->image);
            }
            $imagePath = $request->file('image')->store('success-stories', 'public');
            $data['image'] = $imagePath;
        }

        $successStory->update($data);

        return redirect()->route('success-stories.index')->with('success', 'Kisah sukses berhasil diperbarui.');
    }

    public function destroy(SuccessStory $successStory)
    {
        if ($successStory->image) {
            Storage::disk('public')->delete($successStory->image);
        }
        $successStory->delete();
        return redirect()->route('success-stories.index')->with('success', 'Kisah sukses berhasil dihapus.');
    }
}