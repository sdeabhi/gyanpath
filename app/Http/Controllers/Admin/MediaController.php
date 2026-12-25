<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MediaUploadRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaController extends Controller
{
    private const DIRECTORY = 'media';

    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function index(Request $request): View|JsonResponse
    {
        $disk = Storage::disk('public');
        $files = collect($disk->exists(self::DIRECTORY) ? $disk->files(self::DIRECTORY) : [])
            ->filter(fn (string $path): bool => in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), self::ALLOWED_EXTENSIONS, true))
            ->map(fn (string $path): array => [
                'filename' => basename($path),
                'url' => $disk->url($path),
                'size_kb' => (int) ceil($disk->size($path) / 1024),
                'modified_at' => date('Y-m-d H:i', $disk->lastModified($path)),
                'timestamp' => $disk->lastModified($path),
            ])
            ->sortByDesc('timestamp')
            ->values();

        if ($request->wantsJson()) {
            return response()->json([
                'data' => $files->map(fn (array $item): array => [
                    'filename' => $item['filename'],
                    'url' => $item['url'],
                    'size_kb' => $item['size_kb'],
                    'modified_at' => $item['modified_at'],
                ])->all(),
            ]);
        }

        return view('admin.media.index', [
            'files' => $files,
        ]);
    }

    public function store(MediaUploadRequest $request): RedirectResponse|JsonResponse
    {
        $uploaded = $request->file('file');
        $extension = strtolower($uploaded->guessExtension() ?: $uploaded->getClientOriginalExtension());

        if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            $message = __('admin.media.invalid_type');

            return $request->wantsJson()
                ? response()->json(['message' => $message], 422)
                : redirect()->route('admin.media.index')->with('error', $message);
        }

        $filename = Str::uuid()->toString().'.'.$extension;
        $path = $uploaded->storeAs(self::DIRECTORY, $filename, 'public');
        $url = Storage::disk('public')->url($path);

        Log::info('Admin uploaded media file', [
            'actor_id' => $request->user()?->id,
            'filename' => $filename,
            'size_bytes' => $uploaded->getSize(),
            'ip' => $request->ip(),
        ]);

        $message = __('admin.media.uploaded');

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'data' => ['filename' => $filename, 'url' => $url],
            ], 201);
        }

        return redirect()->route('admin.media.index')->with('success', $message);
    }

    public function destroy(Request $request, string $filename): RedirectResponse|JsonResponse
    {
        $safeName = basename($filename);
        $extension = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));

        if ($safeName !== $filename || ! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            return $request->wantsJson()
                ? response()->json(['message' => __('admin.media.not_found')], 404)
                : redirect()->route('admin.media.index')->with('error', __('admin.media.not_found'));
        }

        $path = self::DIRECTORY.'/'.$safeName;
        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return $request->wantsJson()
                ? response()->json(['message' => __('admin.media.not_found')], 404)
                : redirect()->route('admin.media.index')->with('error', __('admin.media.not_found'));
        }

        $disk->delete($path);

        Log::info('Admin deleted media file', [
            'actor_id' => $request->user()?->id,
            'filename' => $safeName,
            'ip' => $request->ip(),
        ]);

        $message = __('admin.media.deleted');

        if ($request->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('admin.media.index')->with('success', $message);
    }
}
