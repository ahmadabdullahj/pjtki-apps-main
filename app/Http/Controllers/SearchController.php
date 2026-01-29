<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Training;
use App\Models\Article;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->q;

        $jobs = Job::where('title', 'LIKE', "%$keyword%")
                    ->where('is_active', 1)
                    ->get();

        $trainings = Training::where('title', 'LIKE', "%$keyword%")
                    ->where('is_active', 1)
                    ->get();

        $articles = Article::where('title', 'LIKE', "%$keyword%")
                    ->get();

        return view('search.index', compact(
            'keyword',
            'jobs',
            'trainings',
            'articles'
        ));
    }
}
