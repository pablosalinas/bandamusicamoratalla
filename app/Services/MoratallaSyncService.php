<?php

namespace App\Services;

use App\Models\NewsActivity;
use App\Models\NewsImage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MoratallaSyncService
{
    public static function ensureSchema(): void
    {
        try {
            if (Schema::hasTable('news_activities') && !Schema::hasColumn('news_activities', 'sync_uuid')) {
                Schema::table('news_activities', function ($table) {
                    $table->string('sync_uuid', 64)->nullable()->index();
                    $table->string('linked_site', 50)->nullable();
                    $table->unsignedBigInteger('linked_news_id')->nullable();
                });
            }
            if (Schema::hasTable('news_images') && !Schema::hasColumn('news_images', 'sync_media_uuid')) {
                Schema::table('news_images', function ($table) {
                    $table->string('sync_media_uuid', 64)->nullable()->index();
                    $table->unsignedBigInteger('linked_media_id')->nullable();
                });
            }
        } catch (\Throwable $e) {
            // Silencioso si no hay permisos DDL en runtime
        }
    }

    public static function callApi(string $action, array $postFields = [], ?string $localFilePath = null): array
    {
        $baseUrl = rtrim((string) config('services.moratalla_sync.url'), '/');
        $secret = (string) config('services.moratalla_sync.secret');

        if (!$baseUrl || !function_exists('curl_init')) {
            return ['success' => false, 'error' => 'Configuración de sincronización o cURL no disponible'];
        }

        $url = $baseUrl . '/sync_api.php?action=' . urlencode($action);
        $ch = curl_init($url);

        $payload = $postFields;
        if ($localFilePath !== null && is_file($localFilePath)) {
            $payload['file'] = new \CURLFile($localFilePath);
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 45,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_POSTREDIR => CURL_REDIR_POST_ALL,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                'X-Sync-Secret: ' . $secret,
            ],
        ]);

        $raw = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            return ['success' => false, 'error' => 'Error de conexión con moratalla-murcia.com: ' . $err];
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || $httpCode >= 400 || empty($decoded['success'])) {
            return ['success' => false, 'error' => $decoded['error'] ?? "Error HTTP $httpCode"];
        }

        return $decoded;
    }

    public static function syncNews(NewsActivity $news): array
    {
        self::ensureSchema();

        $syncUuid = $news->sync_uuid ?: (string) Str::uuid();
        if (empty($news->sync_uuid)) {
            $news->updateQuietly([
                'sync_uuid' => $syncUuid,
                'linked_site' => 'moratalla',
            ]);
        }

        $res = self::callApi('upsert_news', [
            'sync_uuid' => $syncUuid,
            'source_site' => 'banda',
            'source_news_id' => $news->id,
            'title' => $news->title,
            'content' => $news->content,
            'event_date' => $news->event_date ? $news->event_date->format('Y-m-d') : '',
            'start_date' => $news->active_from ? $news->active_from->format('Y-m-d') : '',
            'end_date' => $news->active_to ? $news->active_to->format('Y-m-d') : '',
            'is_published' => $news->is_published ? 1 : 0,
        ]);

        if (!empty($res['success']) && !empty($res['remote_news_id'])) {
            $news->updateQuietly([
                'sync_uuid' => $syncUuid,
                'linked_site' => 'moratalla',
                'linked_news_id' => (int) $res['remote_news_id'],
            ]);
        }

        return $res;
    }

    public static function deleteNews(NewsActivity $news): array
    {
        if (empty($news->sync_uuid) || empty($news->linked_site)) {
            return ['success' => true];
        }
        return self::callApi('delete_news', [
            'sync_uuid' => $news->sync_uuid,
        ]);
    }

    public static function syncMedia(NewsImage $image, bool $isMain = false): array
    {
        self::ensureSchema();
        $news = $image->newsActivity;
        if (!$news || empty($news->sync_uuid) || empty($news->linked_site)) {
            return ['success' => false, 'error' => 'Noticia no vinculada'];
        }

        $mediaUuid = $image->sync_media_uuid ?: (string) Str::uuid();
        if (empty($image->sync_media_uuid)) {
            $image->updateQuietly(['sync_media_uuid' => $mediaUuid]);
        }

        $absFile = public_path('uploads/news/' . basename($image->file_path));
        $fileToSend = is_file($absFile) ? $absFile : null;

        return self::callApi('upsert_media', [
            'sync_uuid' => $news->sync_uuid,
            'sync_media_uuid' => $mediaUuid,
            'source_media_id' => $image->id,
            'author' => $image->author ?? '',
            'caption' => $image->description ?? '',
            'sort_order' => (int) $image->sort_order,
            'is_main' => $isMain ? '1' : '0',
        ], $fileToSend);
    }

    public static function deleteMedia(NewsImage $image): array
    {
        $news = $image->newsActivity;
        if (!$news || empty($news->sync_uuid) || empty($news->linked_site) || empty($image->sync_media_uuid)) {
            return ['success' => true];
        }
        return self::callApi('delete_media', [
            'sync_uuid' => $news->sync_uuid,
            'sync_media_uuid' => $image->sync_media_uuid,
        ]);
    }
}
