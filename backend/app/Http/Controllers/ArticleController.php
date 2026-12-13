<?php
namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'in:draft,published'],
        ]);

        $articles = Article::with('author:id,name')
            ->when(isset($validated['search']), fn ($q) => $q->where('title', 'like', "%{$validated['search']}%"))
            ->when(isset($validated['category']), fn ($q) => $q->where('category', $validated['category']))
            ->when(isset($validated['status']), function ($q) use ($validated) {
                $validated['status'] === 'published' ? $q->where('is_published', true) : $q->where('is_published', false);
            })
            ->orderByDesc('id')
            ->get()
            ->map(fn (Article $a) => $this->formatArticle($a));

        return response()->json([
            'message' => 'Daftar artikel berhasil diambil.',
            'data' => $articles,
        ]);
    }

    public function show(Article $article)
    {
        $article->load('author:id,name');

        return response()->json([
            'message' => 'Detail artikel berhasil diambil.',
            'data' => $this->formatArticle($article),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:255'],
            'read_time' => ['nullable', 'string', 'max:20'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $article = Article::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'content' => $validated['content'] ?? null,
            'excerpt' => $validated['excerpt'] ?? null,
            'category' => $validated['category'] ?? null,
            'image' => $validated['image'] ?? null,
            'read_time' => $validated['read_time'] ?? null,
            'author_id' => $request->user()->id,
            'is_published' => $validated['is_published'] ?? false,
            'published_at' => !empty($validated['is_published']) ? now() : null,
        ]);

        $article->load('author:id,name');

        return response()->json([
            'message' => 'Artikel berhasil dibuat.',
            'data' => $this->formatArticle($article),
        ], 201);
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:255'],
            'read_time' => ['nullable', 'string', 'max:20'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if (isset($validated['is_published']) && $validated['is_published'] && !$article->published_at) {
            $validated['published_at'] = now();
        }

        $article->update($validated);
        $article->load('author:id,name');

        return response()->json([
            'message' => 'Artikel berhasil diperbarui.',
            'data' => $this->formatArticle($article),
        ]);
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return response()->json([
            'message' => 'Artikel berhasil dihapus.',
        ]);
    }

    public function publicIndex(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $articles = Article::with('author:id,name')
            ->where('is_published', true)
            ->when(isset($validated['search']), fn ($q) => $q->where('title', 'like', "%{$validated['search']}%"))
            ->when(isset($validated['category']), fn ($q) => $q->where('category', $validated['category']))
            ->orderByDesc('published_at')
            ->get()
            ->map(fn (Article $a) => $this->formatArticle($a));

        return response()->json([
            'message' => 'Daftar artikel berhasil diambil.',
            'data' => $articles,
        ]);
    }

    public function publicShow(Article $article)
    {
        if (!$article->is_published) {
            return response()->json(['message' => 'Artikel tidak ditemukan.'], 404);
        }

        $article->load('author:id,name');

        return response()->json([
            'message' => 'Detail artikel berhasil diambil.',
            'data' => $this->formatArticle($article),
        ]);
    }

    private function formatArticle(Article $a): array
    {
        return [
            'id' => $a->id,
            'title' => $a->title,
            'slug' => $a->slug,
            'content' => $a->content,
            'excerpt' => $a->excerpt,
            'category' => $a->category,
            'image' => $a->image,
            'readTime' => $a->read_time,
            'date' => $a->published_at
                ? $a->published_at->isoFormat('DD MMM YYYY')
                : $a->created_at->isoFormat('DD MMM YYYY'),
            'author' => $a->author?->name ?? 'Admin',
            'status' => $a->is_published ? 'Published' : 'Draft',
        ];
    }
}
