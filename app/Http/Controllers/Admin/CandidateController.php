<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => User::where('role', 'candidate')->count(),
            'active' => User::where('role', 'candidate')->where('status', 'active')->count(),
            'pending' => User::where('role', 'candidate')->where('status', 'pending')->count(),
            'banned' => User::where('role', 'candidate')->where('status', 'banned')->count(),
        ];

        $candidates = User::where('role', 'candidate')
            ->with('profile')
            ->latest()
            ->paginate(10);

        return view('admin.candidates.index', compact('stats', 'candidates'));
    }
}
