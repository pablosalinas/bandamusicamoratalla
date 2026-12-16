<?php
// public/sync_api.php (bandamusicamoratalla.com)
// Endpoint receptor para sincronización bidireccional desde moratalla-murcia.com

header('Content-Type: application/json; charset=utf-8');

$envPath = __DIR__ . '/../.env';
$env = [];
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $env[trim($name)] = trim(trim($value), '"\'');
        }
    }
}

$syncSecret = $env['SYNC_SECRET'] ?? 'moratalla_banda_sync_2026_secret_key';
$providedSecret = $_SERVER['HTTP_X_SYNC_SECRET'] ?? $_POST['sync_secret'] ?? '';
if (!$providedSecret || !hash_equals($syncSecret, $providedSecret)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Acceso denegado: secreto de sincronización inválido']);
    exit;
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$db   = $env['DB_DATABASE'] ?? 'bandamusicamoratalla';
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error de conexión a la base de datos']);
    exit;
}

// Asegurar columnas de sincronización de forma aditiva
try {
    $pdo->query("SELECT sync_uuid FROM news_activities LIMIT 1");
} catch (\PDOException $e) {
    try {
        $pdo->exec("ALTER TABLE news_activities ADD COLUMN sync_uuid VARCHAR(64) NULL DEFAULT NULL, ADD COLUMN linked_site VARCHAR(50) NULL DEFAULT NULL, ADD COLUMN linked_news_id BIGINT UNSIGNED NULL DEFAULT NULL");
        $pdo->exec("ALTER TABLE news_activities ADD INDEX idx_news_activities_sync_uuid (sync_uuid)");
    } catch (\PDOException $e2) {}
}

try {
    $pdo->query("SELECT sync_media_uuid FROM news_images LIMIT 1");
} catch (\PDOException $e) {
    try {
        $pdo->exec("ALTER TABLE news_images ADD COLUMN sync_media_uuid VARCHAR(64) NULL DEFAULT NULL, ADD COLUMN linked_media_id BIGINT UNSIGNED NULL DEFAULT NULL");
        $pdo->exec("ALTER TABLE news_images ADD INDEX idx_banda_news_images_sync_media_uuid (sync_media_uuid)");
    } catch (\PDOException $e2) {}
}

function makeSlug(string $title): string {
    $slug = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $title);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $slug), '-'));
    return ($slug ?: 'noticia') . '-' . time();
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'upsert_news':
        $syncUuid = trim($_POST['sync_uuid'] ?? '');
        $sourceNewsId = (int)($_POST['source_news_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $eventDate = !empty($_POST['event_date']) ? date('Y-m-d H:i:s', strtotime($_POST['event_date'])) : null;
        $activeFrom = !empty($_POST['start_date']) ? date('Y-m-d', strtotime($_POST['start_date'])) : null;
        $activeTo = !empty($_POST['end_date']) ? date('Y-m-d', strtotime($_POST['end_date'])) : null;
        $isPublished = isset($_POST['is_published']) ? (int)$_POST['is_published'] : 1;

        if (!$syncUuid || !$title) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'sync_uuid y title son obligatorios']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id FROM news_activities WHERE sync_uuid = ? LIMIT 1");
        $stmt->execute([$syncUuid]);
        $existingId = (int)$stmt->fetchColumn();

        if ($existingId) {
            $upd = $pdo->prepare("UPDATE news_activities SET title = ?, content = ?, event_date = ?, active_from = ?, active_to = ?, is_published = ?, linked_site = 'moratalla', linked_news_id = ?, updated_at = NOW() WHERE id = ?");
            $upd->execute([$title, $content, $eventDate, $activeFrom, $activeTo, $isPublished, $sourceNewsId ?: null, $existingId]);
            $newsId = $existingId;
        } else {
            $slug = makeSlug($title);
            $ins = $pdo->prepare("INSERT INTO news_activities (title, slug, content, event_date, is_published, show_in_hemeroteca, active_from, active_to, sync_uuid, linked_site, linked_news_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 1, ?, ?, ?, 'moratalla', ?, NOW(), NOW())");
            $ins->execute([$title, $slug, $content, $eventDate, $isPublished, $activeFrom, $activeTo, $syncUuid, $sourceNewsId ?: null]);
            $newsId = (int)$pdo->lastInsertId();
        }

        echo json_encode(['success' => true, 'remote_news_id' => $newsId, 'sync_uuid' => $syncUuid]);
        break;

    case 'delete_news':
        $syncUuid = trim($_POST['sync_uuid'] ?? '');
        if (!$syncUuid) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'sync_uuid requerido']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id FROM news_activities WHERE sync_uuid = ? LIMIT 1");
        $stmt->execute([$syncUuid]);
        $newsId = (int)$stmt->fetchColumn();

        if ($newsId) {
            $stmtImgs = $pdo->prepare("SELECT file_path FROM news_images WHERE news_activity_id = ?");
            $stmtImgs->execute([$newsId]);
            foreach ($stmtImgs->fetchAll(PDO::FETCH_COLUMN) as $fPath) {
                $abs = __DIR__ . '/uploads/news/' . basename($fPath);
                if (is_file($abs)) @unlink($abs);
            }
            $pdo->prepare("DELETE FROM news_images WHERE news_activity_id = ?")->execute([$newsId]);
            $pdo->prepare("DELETE FROM media WHERE news_activity_id = ?")->execute([$newsId]);
            $pdo->prepare("DELETE FROM news_activities WHERE id = ?")->execute([$newsId]);
        }

        echo json_encode(['success' => true]);
        break;

    case 'upsert_media':
        $syncUuid = trim($_POST['sync_uuid'] ?? '');
        $syncMediaUuid = trim($_POST['sync_media_uuid'] ?? '');
        $sourceMediaId = (int)($_POST['source_media_id'] ?? 0);
        $author = trim($_POST['author'] ?? '');
        $caption = trim($_POST['caption'] ?? '');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isMain = !empty($_POST['is_main']) && $_POST['is_main'] !== '0';

        if (!$syncUuid || !$syncMediaUuid) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'sync_uuid y sync_media_uuid son obligatorios']);
            exit;
        }

        $stmtNews = $pdo->prepare("SELECT id FROM news_activities WHERE sync_uuid = ? LIMIT 1");
        $stmtNews->execute([$syncUuid]);
        $newsId = (int)$stmtNews->fetchColumn();
        if (!$newsId) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Noticia vinculada no encontrada en bandamusicamoratalla.com']);
            exit;
        }

        $stmtEx = $pdo->prepare("SELECT id, file_path FROM news_images WHERE news_activity_id = ? AND sync_media_uuid = ? LIMIT 1");
        $stmtEx->execute([$newsId, $syncMediaUuid]);
        $existing = $stmtEx->fetch();

        $filename = $existing['file_path'] ?? null;

        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['file'];
            $uploadDir = __DIR__ . '/uploads/news/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $filename = uniqid('sync_') . '.' . ($ext ?: 'bin');
            $targetFile = $uploadDir . $filename;
            if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => 'No se pudo guardar el archivo sincronizado']);
                exit;
            }
        }

        if ($isMain) {
            $pdo->prepare("UPDATE news_images SET sort_order = sort_order + 1 WHERE news_activity_id = ? AND sync_media_uuid != ?")
                ->execute([$newsId, $syncMediaUuid]);
            $sortOrder = 0;
        }

        if ($existing) {
            $pdo->prepare("UPDATE news_images SET file_path = COALESCE(?, file_path), description = ?, author = ?, sort_order = ?, linked_media_id = COALESCE(?, linked_media_id), updated_at = NOW() WHERE id = ?")
                ->execute([$filename, $caption ?: null, $author ?: null, $sortOrder, $sourceMediaId ?: null, $existing['id']]);
            $mediaId = (int)$existing['id'];
        } else {
            if (!$filename) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Se requiere archivo para crear nuevo medio sincronizado']);
                exit;
            }
            $pdo->prepare("INSERT INTO news_images (news_activity_id, file_path, description, author, sort_order, sync_media_uuid, linked_media_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                ->execute([$newsId, $filename, $caption ?: null, $author ?: null, $sortOrder, $syncMediaUuid, $sourceMediaId ?: null]);
            $mediaId = (int)$pdo->lastInsertId();

            try {
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                $type = in_array($ext, ['mp4', 'webm', 'ogg', 'mov', 'avi', 'mkv', '3gp']) ? 'video' : ($ext === 'pdf' ? 'document' : 'image');
                $pdo->prepare("INSERT INTO media (news_activity_id, file_path, type, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())")
                    ->execute([$newsId, 'uploads/news/' . $filename, $type, $sortOrder]);
            } catch (\Exception $e) {}
        }

        echo json_encode(['success' => true, 'remote_media_id' => $mediaId, 'file_path' => 'uploads/news/' . basename($filename)]);
        break;

    case 'delete_media':
        $syncUuid = trim($_POST['sync_uuid'] ?? '');
        $syncMediaUuid = trim($_POST['sync_media_uuid'] ?? '');
        if (!$syncUuid || !$syncMediaUuid) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Faltan parámetros']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT ni.id, ni.file_path FROM news_images ni JOIN news_activities na ON na.id = ni.news_activity_id WHERE na.sync_uuid = ? AND ni.sync_media_uuid = ? LIMIT 1");
        $stmt->execute([$syncUuid, $syncMediaUuid]);
        $row = $stmt->fetch();
        if ($row) {
            $abs = __DIR__ . '/uploads/news/' . basename($row['file_path']);
            if (is_file($abs)) @unlink($abs);
            $pdo->prepare("DELETE FROM news_images WHERE id = ?")->execute([$row['id']]);
            try {
                $pdo->prepare("DELETE FROM media WHERE file_path LIKE ?")->execute(['%' . basename($row['file_path'])]);
            } catch (\Exception $e) {}
        }

        echo json_encode(['success' => true]);
        break;

    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Acción de sincronización no encontrada']);
        break;
}
