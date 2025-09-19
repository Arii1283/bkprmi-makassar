<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $news = News::with('user')
            ->latest()
            ->paginate(10);
            
        $publishedCount = News::published()->count();
        $draftCount = News::draft()->count();
        $totalCount = News::count();
        
        return view('dashboard.index', compact('news', 'publishedCount', 'draftCount', 'totalCount'));
    }
} 