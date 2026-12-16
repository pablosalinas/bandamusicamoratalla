<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsActivity;
use App\Models\NewsImage;
use App\Services\MoratallaSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsImageController extends Controller
{
    public function store(Request $request, NewsActivity $news)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png,webp,pdf,mp4,mov,avi,webm|max:30720',
            'author' => 'nullable|string|max:255',
        ]);

        $file = $request->file('image');
        $ext = strtolower($file->getClientOriginalExtension());
        $filename = uniqid('news_') . '.' . $ext;

        $uploadDir = public_path('uploads/news');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $file->move($uploadDir, $filename);

        $maxSort = $news->newsImages()->max('sort_order') ?? 0;

        $created = $news->newsImages()->create([
            'file_path' => $filename,
            'author' => $request->input('author'),
            'sort_order' => $maxSort + 1,
            'sync_media_uuid' => (string) Str::uuid(),
        ]);

        $msg = 'Archivo añadido a la noticia.';
        if ($news->isLinkedToMoratalla() && $request->boolean('share_with_moratalla')) {
            $isMain = ($news->newsImages()->count() === 1);
            $syncRes = MoratallaSyncService::syncMedia($created, $isMain);
            if (!empty($syncRes['success'])) {
                $msg .= ' Compartido también con moratalla-murcia.com.';
            } else {
                $msg .= ' (Aviso sincronización: ' . ($syncRes['error'] ?? 'Error') . ')';
            }
        }

        return back()->with('success', $msg);
    }

    public function update(Request $request, NewsImage $image)
    {
        $validated = $request->validate([
            'description' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'sort_order' => 'required|integer',
        ]);

        $image->update($validated);

        if ($image->newsActivity && $image->newsActivity->isLinkedToMoratalla() && !empty($image->sync_media_uuid)) {
            MoratallaSyncService::syncMedia($image, false);
        }

        return back()->with('success', 'Imagen actualizada.');
    }

    public function destroy(NewsImage $image)
    {
        if ($image->newsActivity && $image->newsActivity->isLinkedToMoratalla() && !empty($image->sync_media_uuid)) {
            MoratallaSyncService::deleteMedia($image);
        }

        $filePath = public_path('uploads/news/' . $image->file_path);
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $image->delete();

        return back()->with('success', 'Imagen eliminada.');
    }
}
