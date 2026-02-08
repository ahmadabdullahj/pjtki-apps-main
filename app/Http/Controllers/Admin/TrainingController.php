<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\TrainingCenter;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $query = Training::with('trainingCenter');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        $trainings = $query->latest()->paginate(10);

        $stats = [
            'total' => Training::count(),
            'active' => Training::where('is_active', true)->count(),
            'upcoming' => Training::where('start_date', '>', now())->count(),
            'completed' => Training::where('start_date', '<', now())->count(), // Simplified logic
        ];

        return view('admin.trainings.index', compact('stats', 'trainings'));
    }

    public function create()
    {
        $centers = TrainingCenter::where('status', 'verified')->get();
        return view('admin.trainings.create', compact('centers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'training_center_id' => 'required|exists:training_centers,id',
            'category' => 'required|string',
            'description' => 'required|string',
            'duration' => 'required|string',
            'fee' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'instructor' => 'required|string',
            'level' => 'required|integer|min:1',
            'method' => 'required|in:online,offline,hybrid',
            'syllabus' => 'required|string',
            'link' => 'nullable|url',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'quota' => 'required|integer|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('trainings', 'public');
        }

        Training::create([
            'title' => $request->title,
            'training_center_id' => $request->training_center_id,
            'category' => $request->category,
            'description' => $request->description,
            'duration' => $request->duration,
            'fee' => $request->fee,
            'start_date' => $request->start_date,
            'instructor' => $request->instructor,
            'level' => $request->level,
            'method' => $request->method,
            'syllabus' => $request->syllabus,
            'link' => $request->link,
            'is_active' => $request->has('is_active') ? $request->is_active : true,
            'image' => $imagePath,
            'quota' => $request->quota,
        ]);

        return redirect()->route('admin.trainings.index')->with('success', 'Pelatihan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $training = Training::with('trainingCenter', 'enrollments.candidate')->findOrFail($id);
        return view('admin.trainings.show', compact('training'));
    }

    public function edit($id)
    {
        $training = Training::findOrFail($id);
        $centers = TrainingCenter::where('status', 'verified')->get();
        return view('admin.trainings.edit', compact('training', 'centers'));
    }

    public function update(Request $request, $id)
    {
        $training = Training::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'training_center_id' => 'required|exists:training_centers,id',
            'category' => 'required|string',
            'description' => 'required|string',
            'duration' => 'required|string',
            'fee' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'instructor' => 'required|string',
            'level' => 'required|integer|min:1',
            'method' => 'required|in:online,offline,hybrid',
            'syllabus' => 'required|string',
            'link' => 'nullable|url',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'quota' => 'required|integer|min:0',
        ]);

        $data = [
            'title' => $request->title,
            'training_center_id' => $request->training_center_id,
            'category' => $request->category,
            'description' => $request->description,
            'duration' => $request->duration,
            'fee' => $request->fee,
            'start_date' => $request->start_date,
            'instructor' => $request->instructor,
            'level' => $request->level,
            'method' => $request->method,
            'syllabus' => $request->syllabus,
            'link' => $request->link,
            'is_active' => $request->boolean('is_active'),
            'quota' => $request->quota,
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($training->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($training->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($training->image);
            }
            $data['image'] = $request->file('image')->store('trainings', 'public');
        }

        $training->update($data);

        return redirect()->route('admin.trainings.index')->with('success', 'Pelatihan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $training = Training::findOrFail($id);
        $training->delete();

        return redirect()->route('admin.trainings.index')->with('success', 'Pelatihan berhasil dihapus.');
    }
}
