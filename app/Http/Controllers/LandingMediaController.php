<?php

namespace App\Http\Controllers;

use App\Models\LandingMedia;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class LandingMediaController extends Controller
{
    public function __construct()
    {
        $this->middleware(function (Request $request, Closure $next) {
            abort_unless($request->user()?->hasRole('super_admin'), 403);

            return $next($request);
        });
    }

    public function index(): View
    {
        $media = LandingMedia::query()
            ->whereIn('type', ['image', 'video'])
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('landing-media.index', compact('media'));
    }

    public function storeImages(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $nextOrder = (int) LandingMedia::query()->max('sort_order') + 1;

        foreach ($validated['images'] as $image) {
            $path = $image->store('landing-media/images', 'public');

            if ($path === false) {
                throw new RuntimeException('Gambar carousel gagal disimpan.');
            }

            LandingMedia::create([
                'type' => 'image',
                'title' => $image->getClientOriginalName(),
                'path' => $path,
                'is_active' => true,
                'sort_order' => $nextOrder++,
                'uploaded_by' => $request->user()?->id,
            ]);
        }

        $this->recordActivity('Media landing ditambah', count($validated['images']).' gambar carousel ditambahkan.');

        return redirect()->route('landing-media.index')
            ->with('success', 'Gambar carousel berhasil ditambahkan.');
    }

    public function storeVideo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'video' => ['required', 'file', 'mimes:mp4,webm', 'max:102400'],
            'title' => ['nullable', 'string', 'max:150'],
        ]);

        $path = $validated['video']->store('landing-media/videos', 'public');

        if ($path === false) {
            throw new RuntimeException('Video landing page gagal disimpan.');
        }

        LandingMedia::create([
            'type' => 'video',
            'title' => $validated['title'] ?: $validated['video']->getClientOriginalName(),
            'path' => $path,
            'is_active' => true,
            'sort_order' => (int) LandingMedia::query()->max('sort_order') + 1,
            'uploaded_by' => $request->user()?->id,
        ]);

        $this->recordActivity('Video landing ditambah', 'Video halaman awal berhasil ditambahkan.');

        return redirect()->route('landing-media.index')
            ->with('success', 'Video landing page berhasil ditambahkan.');
    }

    public function storeVideoChunk(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'chunk' => ['required', 'file', 'max:2048'],
            'upload_id' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]+$/', 'max:64'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'chunk_count' => ['required', 'integer', 'min:1'],
            'file_name' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:150'],
        ]);

        $chunkIndex = (int) $validated['chunk_index'];
        $chunkCount = (int) $validated['chunk_count'];
        $extension = strtolower(pathinfo($validated['file_name'], PATHINFO_EXTENSION));

        if (! in_array($extension, ['mp4', 'webm'], true)) {
            return response()->json(['message' => 'Format video harus MP4 atau WebM.'], 422);
        }

        $tempDisk = Storage::disk('local');
        $chunkDirectory = "landing-media-temp/{$validated['upload_id']}";
        $chunkPath = "{$chunkDirectory}/chunk-{$chunkIndex}";

        $stream = fopen($validated['chunk']->getRealPath(), 'rb');

        if ($stream === false) {
            throw new RuntimeException('Chunk video gagal dibaca.');
        }

        $tempDisk->writeStream($chunkPath, $stream);
        fclose($stream);

        if ($chunkIndex !== $chunkCount - 1) {
            return response()->json(['complete' => false]);
        }

        $storedName = str_replace('.'.$extension, '', $validated['file_name']);
        $storedName = str($storedName)->slug('_')->limit(80, '')->toString();
        $storedName = $storedName === '' ? 'landing-video' : $storedName;
        $path = 'landing-media/videos/'.uniqid($storedName.'_', true).'.'.$extension;
        $publicDisk = Storage::disk('public');
        $publicDisk->put($path, '');
        $output = fopen($publicDisk->path($path), 'ab');

        if ($output === false) {
            throw new RuntimeException('File video hasil gabungan gagal dibuat.');
        }

        for ($index = 0; $index < $chunkCount; $index++) {
            $sourcePath = "{$chunkDirectory}/chunk-{$index}";

            if (! $tempDisk->exists($sourcePath)) {
                fclose($output);
                throw new RuntimeException('Sebagian chunk video tidak ditemukan.');
            }

            $source = fopen($tempDisk->path($sourcePath), 'rb');

            if ($source === false) {
                fclose($output);
                throw new RuntimeException('Chunk video gagal digabungkan.');
            }

            stream_copy_to_stream($source, $output);
            fclose($source);
        }

        fclose($output);
        $tempDisk->deleteDirectory($chunkDirectory);

        LandingMedia::create([
            'type' => 'video',
            'title' => $validated['title'] ?: $validated['file_name'],
            'path' => $path,
            'is_active' => true,
            'sort_order' => (int) LandingMedia::query()->max('sort_order') + 1,
            'uploaded_by' => $request->user()?->id,
        ]);

        $this->recordActivity('Video landing ditambah', 'Video halaman awal berhasil ditambahkan.');

        return response()->json(['complete' => true]);
    }

    public function destroy(LandingMedia $landingMedia): RedirectResponse
    {
        $disk = Storage::disk('public');

        if ($disk->exists($landingMedia->path) && ! $disk->delete($landingMedia->path)) {
            throw new RuntimeException('File media landing gagal dihapus.');
        }

        $landingMedia->delete();
        $this->recordActivity('Media landing dihapus', 'Satu media halaman awal dihapus.');

        return redirect()->route('landing-media.index')
            ->with('success', 'Media landing berhasil dihapus.');
    }
}
