<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::where('is_published', true);

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $news = $query->orderBy('published_at', 'desc')
            ->paginate(12);

        $categories = News::where('is_published', true)
            ->distinct()
            ->pluck('category');

        return view('news.index', compact('news', 'categories'));
    }

    public function show($slug)
    {
        $news = News::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->where('category', $news->category)
            ->take(3)
            ->get();

        return view('news.show', compact('news', 'relatedNews'));
    }
}
