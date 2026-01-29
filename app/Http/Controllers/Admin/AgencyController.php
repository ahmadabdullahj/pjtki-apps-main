<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Agency::count(),
            'verified' => Agency::where('status', 'verified')->count(),
            'pending' => Agency::where('status', 'pending')->count(),
            'rejected' => Agency::where('status', 'rejected')->count(),
        ];

        $agencies = Agency::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.agencies.index', compact('stats', 'agencies'));
    }
}
