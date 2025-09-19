<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Menampilkan detail berita untuk publik
     */
    public function showPublic(News $news)
    {
        // Hanya tampilkan berita yang published
        if ($news->status !== 'published') {
            abort(404);
        }

        // --- TF-IDF Based Recommendation ---
        $allNews = News::published()->where('id', '!=', $news->id)->get();
        $targetTags = $news->tagsArray;

        // Step 1: Build tag list for all news
        $tagDocs = [];
        foreach ($allNews as $item) {
            $tagDocs[$item->id] = $item->tagsArray;
        }

        // Step 2: Calculate IDF for each tag in all news
        $allTags = array_merge(...array_values($tagDocs));
        $uniqueTags = array_unique($allTags);
        $N = count($tagDocs);
        $idf = [];
        foreach ($uniqueTags as $tag) {
            $df = 0;
            foreach ($tagDocs as $tags) {
                if (in_array($tag, $tags)) $df++;
            }
            $idf[$tag] = $df > 0 ? log($N / $df) : 0;
        }

        // Step 3: Calculate TF-IDF vector for target news
        $targetVector = [];
        foreach ($uniqueTags as $tag) {
            $tf = in_array($tag, $targetTags) ? 1 : 0;
            $targetVector[$tag] = $tf * ($idf[$tag] ?? 0);
        }

        // Step 4: Calculate TF-IDF vector for each other news
        $scores = [];
        foreach ($allNews as $item) {
            $vector = [];
            foreach ($uniqueTags as $tag) {
                $tf = in_array($tag, $item->tagsArray) ? 1 : 0;
                $vector[$tag] = $tf * ($idf[$tag] ?? 0);
            }
            // Cosine similarity
            $dot = 0; $normA = 0; $normB = 0;
            foreach ($uniqueTags as $tag) {
                $dot += $targetVector[$tag] * $vector[$tag];
                $normA += pow($targetVector[$tag], 2);
                $normB += pow($vector[$tag], 2);
            }
            $similarity = ($normA && $normB) ? $dot / (sqrt($normA) * sqrt($normB)) : 0;
            $scores[$item->id] = $similarity;
        }

        // Step 5: Sort and get top 4 recommended news
        arsort($scores);
        $recommendedIds = array_slice(array_keys($scores), 0, 4);
        $recommendedNews = $allNews->whereIn('id', $recommendedIds);

        return view('news.show_public', compact('news', 'recommendedNews'));
    }
    public function __construct()
    {
        $this->middleware('auth')->except('showPublic');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::with('user')->latest()->paginate(10);
        return view('dashboard.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date'
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('news', 'public');
            $data['image'] = $imagePath;
        }

        if ($request->status === 'published' && empty($request->published_at)) {
            $data['published_at'] = now();
        } elseif ($request->status === 'draft') {
            $data['published_at'] = null; // Pastikan draft tidak punya published_at
        }

        News::create($data);

        // Redirect ke dashboard agar berita terbaru langsung terlihat
        return redirect()->route('dashboard')->with('success', 'Berita berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        return view('dashboard.news.show', compact('news'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        return view('dashboard.news.edit', compact('news'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            $imagePath = $request->file('image')->store('news', 'public');
            $data['image'] = $imagePath;
        }

        if ($request->status === 'published' && empty($request->published_at)) {
            $data['published_at'] = now();
        } elseif ($request->status === 'draft') {
            $data['published_at'] = null; // Pastikan draft tidak punya published_at
        }

        $news->update($data);

        // Redirect ke dashboard agar berita terbaru langsung terlihat
        return redirect()->route('dashboard')->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }
        
        $news->delete(); // Soft delete

        // Redirect ke dashboard setelah menghapus berita
        return redirect()->route('dashboard')->with('success', 'Berita berhasil dihapus!');
    }

    /**
     * Force delete berita (hapus permanen)
     */
    public function forceDelete(News $news)
    {
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }
        
        $news->forceDelete(); // Force delete (hapus permanen)

        return redirect()->route('dashboard')->with('success', 'Berita berhasil dihapus permanen!');
    }

    /**
     * Toggle status berita
     */
    public function toggleStatus(News $news)
    {
        if ($news->status === 'draft') {
            $news->update([
                'status' => 'published',
                'published_at' => now()
            ]);
            $message = 'Berita berhasil dipublikasikan!';
        } else {
            $news->update([
                'status' => 'draft',
                'published_at' => null
            ]);
            $message = 'Berita berhasil diubah ke draft!';
        }

        return redirect()->route('dashboard')->with('success', $message);
    }
} 