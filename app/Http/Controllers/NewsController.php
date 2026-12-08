<?php

namespace App\Http\Controllers;

use App\Models\News;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class NewsController extends Controller
{
    public function __construct()
    {
        $this->middleware(function (Request $request, Closure $next) {
            abort_unless($request->user()?->hasRole('super_admin'), 403);

            return $next($request);
        })->except('show');
    }

    public function index(): View
    {
        $newsItems = News::query()->latest('id')->paginate(15);

        return view('news.index', compact('newsItems'));
    }

    public function create(): View
    {
        return view('news.form', ['news' => new News]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['published_at'] = $data['is_published'] ? now() : null;
        unset($data['is_published'], $data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }

        News::create($data);
        $this->recordActivity('Berita ditambah', 'Berita baru ditambahkan.');

        return redirect()->route('news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(News $news): View
    {
        abort_if($news->published_at === null || $news->published_at->isFuture(), 404);

        $otherNews = News::query()
            ->where('id', '!=', $news->id)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get(['id', 'title', 'body', 'image_path', 'published_at']);

        return view('news.show', compact('news', 'otherNews'));
    }

    public function edit(News $news): View
    {
        return view('news.form', compact('news'));
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['published_at'] = $data['is_published'] ? ($news->published_at ?? now()) : null;
        unset($data['is_published'], $data['image']);

        $oldImage = $news->image_path;
        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }

        $news->update($data);

        if (isset($data['image_path']) && $oldImage) {
            $this->deleteImage($oldImage);
        }

        $this->recordActivity('Berita diubah', 'Berita diperbarui.');

        return redirect()->route('news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        if ($news->image_path) {
            $this->deleteImage($news->image_path);
        }

        $news->delete();
        $this->recordActivity('Berita dihapus', 'Berita dihapus.');

        return redirect()->route('news.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'is_published' => ['required', 'boolean'],
        ]);
    }

    private function storeImage(Request $request): string
    {
        $path = $request->file('image')->store('news', 'public');

        if ($path === false) {
            throw new RuntimeException('Gambar berita gagal disimpan.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Gambar berita gagal dihapus.');
        }
    }
}
