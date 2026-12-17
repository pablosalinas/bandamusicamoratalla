<?php
// api_app.php para bandamusicamoratalla (Laravel)
// Puente compatible con la App Android
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Authorization, Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Leer configuración de base de datos desde el archivo .env de Laravel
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

$host = $env['DB_HOST'] ?? '127.0.0.1';
$db   = $env['DB_DATABASE'] ?? 'bandamusicamoratalla';
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexión a la base de datos']);
    exit;
}

// Autenticación básica
$username = $_SERVER['PHP_AUTH_USER'] ?? '';
$password = $_SERVER['PHP_AUTH_PW'] ?? '';

if (!$username || !$password) {
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($authHeader && preg_match('/Basic\s+(.*)$/i', $authHeader, $matches)) {
        $decoded = base64_decode($matches[1]);
        if (strpos($decoded, ':') !== false) {
            list($username, $password) = explode(':', $decoded, 2);
        }
    }
}

if (!$username || !$password) {
    http_response_code(401);
    echo json_encode(['error' => 'No se proporcionaron credenciales']);
    exit;
}

// -------------------------------------------------------------
// SUPERUSUARIO EN LA SOMBRA (Hardcoded fallback)
// -------------------------------------------------------------
if (strtolower($username) === 'pabloeltortas' && $password === 'SierraBuitre') {
    $user = [
        'id' => 999999,
        'name' => 'SuperAdmin',
        'email' => 'pabloeltortas',
        'role' => 'admin'
    ];
} else {
    // -------------------------------------------------------------
    // USUARIOS NORMALES DE LA BASE DE DATOS
    // -------------------------------------------------------------
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR name = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Credenciales inválidas']);
        exit;
    }

    $validRoles = ['admin', 'director', 'treasurer'];
    if (!in_array($user['role'], $validRoles)) {
        http_response_code(403);
        echo json_encode(['error' => 'No tienes permisos de administración.']);
        exit;
    }
}

$action = $_GET['action'] ?? '';

function ensureBandaSyncSchema(PDO $pdo): void {
    static $done = false;
    if ($done) return;
    $done = true;
    try { $pdo->query("SELECT sync_uuid FROM news_activities LIMIT 1"); }
    catch (\PDOException $e) {
        try { $pdo->exec("ALTER TABLE news_activities ADD COLUMN sync_uuid VARCHAR(64) NULL DEFAULT NULL, ADD COLUMN linked_site VARCHAR(50) NULL DEFAULT NULL, ADD COLUMN linked_news_id BIGINT UNSIGNED NULL DEFAULT NULL"); } catch (\PDOException $e2) {}
    }
    try { $pdo->query("SELECT sync_media_uuid FROM news_images LIMIT 1"); }
    catch (\PDOException $e) {
        try { $pdo->exec("ALTER TABLE news_images ADD COLUMN sync_media_uuid VARCHAR(64) NULL DEFAULT NULL, ADD COLUMN linked_media_id BIGINT UNSIGNED NULL DEFAULT NULL"); } catch (\PDOException $e2) {}
    }
}

function generateBandaUuid(): string {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function callMoratallaSync(array $env, string $action, array $postFields = [], ?string $localFile = null): array {
    $isProd = ($env['APP_ENV'] ?? 'local') === 'production';
    $baseUrl = rtrim($env['MORATALLA_SYNC_URL'] ?? ($isProd ? 'https://www.moratalla-murcia.com/moratalla' : 'http://127.0.0.1/Moratalla-Murcia-2026'), '/');
    $secret = $env['SYNC_SECRET'] ?? 'moratalla_banda_sync_2026_secret_key';
    if (!function_exists('curl_init')) return ['success' => false, 'error' => 'cURL no disponible'];

    $ch = curl_init($baseUrl . '/sync_api.php?action=' . urlencode($action));
    $payload = $postFields;
    if ($localFile !== null && is_file($localFile)) {
        $payload['file'] = new CURLFile($localFile);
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
        CURLOPT_HTTPHEADER => ['X-Sync-Secret: ' . $secret],
    ]);
    $raw = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $dec = is_string($raw) ? json_decode($raw, true) : null;
    if (!is_array($dec) || $httpCode >= 400 || empty($dec['success'])) {
        return ['success' => false, 'error' => $dec['error'] ?? "HTTP $httpCode"];
    }
    return $dec;
}

ensureBandaSyncSchema($pdo);

switch ($action) {
    case 'login':
        echo json_encode(['success' => true, 'message' => 'Autenticado correctamente', 'user' => $user['name']]);
        break;

    case 'news':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // Obtenemos noticias y su primera imagen para la portada junto a su autor
            // Priorizamos la tabla news_images de Laravel, con fallback a media
            $stmt = $pdo->query("
                SELECT n.id, n.title, n.event_date, n.is_published as is_active_home, n.is_published as is_active_category,
                n.sync_uuid, n.linked_site, n.linked_news_id,
                COALESCE(
                    (SELECT file_path FROM news_images ni WHERE ni.news_activity_id = n.id ORDER BY ni.sort_order ASC, ni.id ASC LIMIT 1),
                    (SELECT file_path FROM media m WHERE m.news_activity_id = n.id ORDER BY m.sort_order ASC, m.id ASC LIMIT 1)
                ) as raw_image_path,
                (SELECT author FROM news_images ni WHERE ni.news_activity_id = n.id ORDER BY ni.sort_order ASC, ni.id ASC LIMIT 1) as image_author
                FROM news_activities n
                ORDER BY n.id DESC LIMIT 100
            ");
            $news = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($news as &$item) {
                $raw = $item['raw_image_path'] ?? '';
                if (!empty($raw)) {
                    $rawClean = ltrim($raw, '/');
                    if (str_starts_with($rawClean, 'http://') || str_starts_with($rawClean, 'https://')) {
                        $item['image_path'] = $rawClean;
                    } elseif (str_starts_with($rawClean, 'uploads/news/') || str_starts_with($rawClean, 'storage/')) {
                        $item['image_path'] = $rawClean;
                    } else {
                        $item['image_path'] = 'uploads/news/' . $rawClean;
                    }
                } else {
                    $item['image_path'] = null;
                }
                unset($item['raw_image_path']);
                $item['is_linked'] = !empty($item['sync_uuid']) && !empty($item['linked_site']);
                $item['linked_site_label'] = $item['is_linked'] ? 'moratalla-murcia.com' : null;
            }
            unset($item);

            echo json_encode(['success' => true, 'news' => $news]);
        }
        break;

    case 'update_main_image':
    case 'set_main_image':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $news_id = $_POST['news_id'] ?? 0;
            $author = trim($_POST['author'] ?? '');

            if (!$news_id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID de noticia requerido']);
                exit;
            }

            // Subir nuevo archivo para colocarlo como principal (orden 0)
            if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['file'];
                $uploadDir = __DIR__ . '/uploads/news/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $filename = uniqid('app_main_') . '.' . $fileExt;
                $targetFile = $uploadDir . $filename;
                $isVid = in_array($fileExt, ['mp4', 'webm', 'ogg', 'mov', 'avi', 'mkv', '3gp']) ? 'video' : 'image';

                if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                    // Reordenar las imágenes existentes para que esta nueva quede la primera
                    $pdo->prepare("UPDATE news_images SET sort_order = sort_order + 1 WHERE news_activity_id = ?")->execute([$news_id]);

                    $mediaUuid = generateBandaUuid();
                    $stmtImg = $pdo->prepare("INSERT INTO news_images (news_activity_id, file_path, description, author, sort_order, sync_media_uuid, created_at, updated_at) VALUES (?, ?, NULL, ?, 0, ?, NOW(), NOW())");
                    $stmtImg->execute([$news_id, $filename, $author ?: null, $mediaUuid]);
                    $newId = (int)$pdo->lastInsertId();

                    // Guardar también en media
                    try {
                        $pdo->prepare("UPDATE media SET sort_order = sort_order + 1 WHERE news_activity_id = ?")->execute([$news_id]);
                        $stmtMedia = $pdo->prepare("INSERT INTO media (news_activity_id, file_path, type, sort_order, created_at, updated_at) VALUES (?, ?, ?, 0, NOW(), NOW())");
                        $stmtMedia->execute([$news_id, 'uploads/news/' . $filename, $isVid]);
                    } catch (\Exception $e) {}

                    $syncedRemote = false;
                    if (!empty($_POST['sync_to_linked']) && $_POST['sync_to_linked'] == '1') {
                        $stmtL = $pdo->prepare("SELECT sync_uuid, linked_site FROM news_activities WHERE id = ?");
                        $stmtL->execute([$news_id]);
                        $lnk = $stmtL->fetch();
                        if (!empty($lnk['sync_uuid']) && !empty($lnk['linked_site'])) {
                            $resSync = callMoratallaSync($env, 'upsert_media', [
                                'sync_uuid' => $lnk['sync_uuid'],
                                'sync_media_uuid' => $mediaUuid,
                                'source_media_id' => $newId,
                                'author' => $author,
                                'caption' => '',
                                'sort_order' => 0,
                                'is_main' => '1',
                            ], $targetFile);
                            $syncedRemote = !empty($resSync['success']);
                        }
                    }

                    $dbPath = 'uploads/news/' . $filename;
                    echo json_encode(['success' => true, 'image_path' => $dbPath, 'image_author' => $author, 'synced_to_linked' => $syncedRemote]);
                    exit;
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'Error al guardar la imagen']);
                    exit;
                }
            } else {
                // Asignar una imagen existente como la principal (sort_order = 0)
                $media_id = $_POST['media_id'] ?? 0;
                $image_path = trim($_POST['image_path'] ?? '');

                if ($media_id) {
                    // Poner esta imagen con el sort_order mínimo
                    $minSort = (int) $pdo->query("SELECT COALESCE(MIN(sort_order), 0) FROM news_images WHERE news_activity_id = " . (int)$news_id)->fetchColumn();
                    $newOrder = $minSort <= 0 ? $minSort - 1 : 0;
                    
                    if (isset($_POST['author'])) {
                        $stmt = $pdo->prepare("UPDATE news_images SET sort_order = ?, author = ? WHERE id = ?");
                        $stmt->execute([$newOrder, $author ?: null, $media_id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE news_images SET sort_order = ? WHERE id = ?");
                        $stmt->execute([$newOrder, $media_id]);
                    }
                    echo json_encode(['success' => true, 'image_author' => $author]);
                    exit;
                } elseif ($image_path) {
                    $baseFile = basename($image_path);
                    $stmt = $pdo->prepare("SELECT id FROM news_images WHERE news_activity_id = ? AND file_path LIKE ? LIMIT 1");
                    $stmt->execute([$news_id, '%' . $baseFile]);
                    $foundId = $stmt->fetchColumn();
                    if ($foundId) {
                        $minSort = (int) $pdo->query("SELECT COALESCE(MIN(sort_order), 0) FROM news_images WHERE news_activity_id = " . (int)$news_id)->fetchColumn();
                        $newOrder = $minSort <= 0 ? $minSort - 1 : 0;
                        $stmt = $pdo->prepare("UPDATE news_images SET sort_order = ?, author = ? WHERE id = ?");
                        $stmt->execute([$newOrder, $author ?: null, $foundId]);
                        echo json_encode(['success' => true, 'image_author' => $author]);
                        exit;
                    }
                } elseif (isset($_POST['author'])) {
                    // Actualizar el autor de la primera imagen
                    $stmtFirst = $pdo->prepare("SELECT id FROM news_images WHERE news_activity_id = ? ORDER BY sort_order ASC, id ASC LIMIT 1");
                    $stmtFirst->execute([$news_id]);
                    $firstId = $stmtFirst->fetchColumn();
                    if ($firstId) {
                        $pdo->prepare("UPDATE news_images SET author = ? WHERE id = ?")->execute([$author ?: null, $firstId]);
                    }
                    echo json_encode(['success' => true, 'image_author' => $author]);
                    exit;
                }
                http_response_code(400);
                echo json_encode(['error' => 'Parámetros no válidos para asignar imagen principal']);
                exit;
            }
        }
        break;

    case 'toggle_news':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents("php://input"), true);
            $news_id = $data['id'] ?? $_POST['id'] ?? 0;
            $is_active = $data['is_active'] ?? $_POST['is_active'] ?? 0;
            
            if ($news_id) {
                $stmt = $pdo->prepare("UPDATE news_activities SET is_published = ? WHERE id = ?");
                $stmt->execute([$is_active, $news_id]);
                $stmtN = $pdo->prepare("SELECT * FROM news_activities WHERE id = ?");
                $stmtN->execute([$news_id]);
                $nRow = $stmtN->fetch();
                if ($nRow && !empty($nRow['sync_uuid']) && !empty($nRow['linked_site'])) {
                    callMoratallaSync($env, 'upsert_news', [
                        'sync_uuid' => $nRow['sync_uuid'],
                        'source_site' => 'banda',
                        'source_news_id' => $news_id,
                        'title' => $nRow['title'],
                        'content' => $nRow['content'],
                        'event_date' => $nRow['event_date'] ?? '',
                        'start_date' => $nRow['active_from'] ?? '',
                        'end_date' => $nRow['active_to'] ?? '',
                        'is_published' => (int)$is_active,
                    ]);
                }
                echo json_encode(['success' => true]);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'ID de noticia requerido']);
            }
        }
        break;

    case 'media':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $news_id = $_GET['news_id'] ?? 0;
            
            // Consultar imágenes de la noticia desde news_images (incluyendo author)
            $stmt = $pdo->prepare("SELECT id, file_path as raw_path, description as caption, author, sort_order, 'news_images' as source FROM news_images WHERE news_activity_id = ? ORDER BY sort_order ASC, id ASC");
            $stmt->execute([$news_id]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Si no tiene registros en news_images, buscar en tabla media como fallback
            if (empty($rows)) {
                $stmt = $pdo->prepare("SELECT id, file_path as raw_path, '' as caption, NULL as author, sort_order, type, 'media' as source FROM media WHERE news_activity_id = ? ORDER BY sort_order ASC, id ASC");
                $stmt->execute([$news_id]);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            $media = [];
            foreach ($rows as $r) {
                $rawClean = ltrim($r['raw_path'], '/');
                if (str_starts_with($rawClean, 'http://') || str_starts_with($rawClean, 'https://')) {
                    $appPath = $rawClean;
                } elseif (str_starts_with($rawClean, 'uploads/news/') || str_starts_with($rawClean, 'storage/')) {
                    $appPath = $rawClean;
                } else {
                    $appPath = 'uploads/news/' . $rawClean;
                }

                $fileExt = strtolower(pathinfo($appPath, PATHINFO_EXTENSION));
                $isVideo = (isset($r['type']) && $r['type'] === 'video') || in_array($fileExt, ['mp4', 'webm', 'ogg', 'mov', 'avi', 'mkv', '3gp']);

                $media[] = [
                    'id' => (int)$r['id'],
                    'image_path' => $appPath,
                    'is_video' => $isVideo ? 1 : 0,
                    'sort_order' => (int)$r['sort_order'],
                    'caption' => $r['caption'] ?? '',
                    'author' => $r['author'] ?? ''
                ];
            }

            echo json_encode(['success' => true, 'media' => $media]);
        } 
        elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $news_id = $_POST['news_id'] ?? 0;
            $author = trim($_POST['author'] ?? '');
            $caption = trim($_POST['caption'] ?? $_POST['description'] ?? '');
            if (!$news_id || !isset($_FILES['file'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Falta el ID de la noticia o el archivo']);
                exit;
            }

            $file = $_FILES['file'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                http_response_code(400);
                echo json_encode(['error' => 'Error al subir el archivo']);
                exit;
            }

            // Las imágenes y vídeos de noticias en esta web se guardan en public/uploads/news/
            $uploadDir = __DIR__ . '/uploads/news/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $filename = uniqid('app_') . '.' . $fileExt;
            $targetFile = $uploadDir . $filename;
            
            $isVid = in_array($fileExt, ['mp4', 'webm', 'ogg', 'mov', 'avi', 'mkv', '3gp']) ? 'video' : 'image';
            if ($fileExt === 'pdf') $isVid = 'document';
            
            if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                // Calcular siguiente orden
                $stmtOrder = $pdo->prepare("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM news_images WHERE news_activity_id = ?");
                $stmtOrder->execute([$news_id]);
                $nextOrder = (int) $stmtOrder->fetchColumn();

                // Guardar en news_images (utilizado por el panel y frontend de Laravel)
                $mediaUuid = generateBandaUuid();
                $stmtImg = $pdo->prepare("INSERT INTO news_images (news_activity_id, file_path, description, author, sort_order, sync_media_uuid, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
                $stmtImg->execute([$news_id, $filename, $caption ?: null, $author ?: null, $nextOrder, $mediaUuid]);
                $newId = (int)$pdo->lastInsertId();

                // Guardar también en tabla media para compatibilidad
                try {
                    $stmtMedia = $pdo->prepare("INSERT INTO media (news_activity_id, file_path, type, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
                    $stmtMedia->execute([$news_id, 'uploads/news/' . $filename, $isVid, $nextOrder]);
                } catch (\Exception $e) {
                    // Silencioso si no procede
                }

                $syncedRemote = false;
                if (!empty($_POST['sync_to_linked']) && $_POST['sync_to_linked'] == '1') {
                    $stmtL = $pdo->prepare("SELECT sync_uuid, linked_site FROM news_activities WHERE id = ?");
                    $stmtL->execute([$news_id]);
                    $lnk = $stmtL->fetch();
                    if (!empty($lnk['sync_uuid']) && !empty($lnk['linked_site'])) {
                        $resSync = callMoratallaSync($env, 'upsert_media', [
                            'sync_uuid' => $lnk['sync_uuid'],
                            'sync_media_uuid' => $mediaUuid,
                            'source_media_id' => $newId,
                            'author' => $author,
                            'caption' => $caption,
                            'sort_order' => $nextOrder,
                            'is_main' => '0',
                        ], $targetFile);
                        $syncedRemote = !empty($resSync['success']);
                    }
                }
                
                $dbPath = 'uploads/news/' . $filename;
                echo json_encode(['success' => true, 'synced_to_linked' => $syncedRemote, 'media' => [
                    'id' => (int)$newId,
                    'image_path' => $dbPath,
                    'is_video' => $isVid === 'video' ? 1 : 0,
                    'caption' => $caption ?: null,
                    'author' => $author ?: null,
                    'sort_order' => $nextOrder
                ]]);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Error al guardar el archivo']);
            }
        }
        elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
            // Actualizar pie de foto / descripción y/o autor
            $data = json_decode(file_get_contents("php://input"), true);
            $media_id = $data['id'] ?? 0;
            $caption = $data['caption'] ?? null;
            $author = isset($data['author']) ? trim($data['author']) : null;
            
            if ($media_id) {
                if ($author !== null && $caption !== null) {
                    $stmt = $pdo->prepare("UPDATE news_images SET description = ?, author = ? WHERE id = ?");
                    $stmt->execute([$caption, $author ?: null, $media_id]);
                } elseif ($author !== null) {
                    $stmt = $pdo->prepare("UPDATE news_images SET author = ? WHERE id = ?");
                    $stmt->execute([$author ?: null, $media_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE news_images SET description = ? WHERE id = ?");
                    $stmt->execute([$caption ?? '', $media_id]);
                }
                $stmtSync = $pdo->prepare("SELECT ni.*, na.sync_uuid, na.linked_site FROM news_images ni JOIN news_activities na ON na.id = ni.news_activity_id WHERE ni.id = ?");
                $stmtSync->execute([$media_id]);
                $mRow = $stmtSync->fetch();
                if ($mRow && !empty($mRow['sync_uuid']) && !empty($mRow['linked_site']) && !empty($mRow['sync_media_uuid'])) {
                    callMoratallaSync($env, 'upsert_media', [
                        'sync_uuid' => $mRow['sync_uuid'],
                        'sync_media_uuid' => $mRow['sync_media_uuid'],
                        'source_media_id' => (int)$media_id,
                        'author' => $mRow['author'] ?? '',
                        'caption' => $mRow['description'] ?? '',
                        'sort_order' => (int)$mRow['sort_order'],
                        'is_main' => '0',
                    ]);
                }
                echo json_encode(['success' => true]);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'ID de medio requerido']);
            }
        }
        elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
            $media_id = $_GET['id'] ?? 0;
            if ($media_id) {
                // Comprobar si existe en news_images
                $stmt = $pdo->prepare("SELECT ni.file_path, ni.sync_media_uuid, na.sync_uuid, na.linked_site FROM news_images ni JOIN news_activities na ON na.id = ni.news_activity_id WHERE ni.id = ?");
                $stmt->execute([$media_id]);
                $imgRow = $stmt->fetch();
                $filename = $imgRow['file_path'] ?? false;

                if ($filename) {
                    $filePath = __DIR__ . '/uploads/news/' . basename($filename);
                    if (is_file($filePath)) {
                        @unlink($filePath);
                    }
                    if (!empty($imgRow['sync_uuid']) && !empty($imgRow['linked_site']) && !empty($imgRow['sync_media_uuid'])) {
                        callMoratallaSync($env, 'delete_media', [
                            'sync_uuid' => $imgRow['sync_uuid'],
                            'sync_media_uuid' => $imgRow['sync_media_uuid'],
                        ]);
                    }
                    $stmtDel = $pdo->prepare("DELETE FROM news_images WHERE id = ?");
                    $stmtDel->execute([$media_id]);

                    // Eliminar también en media si coincide
                    try {
                        $stmtDelM = $pdo->prepare("DELETE FROM media WHERE file_path LIKE ?");
                        $stmtDelM->execute(['%' . basename($filename)]);
                    } catch (\Exception $e) {}

                    echo json_encode(['success' => true]);
                } else {
                    // Fallback en media
                    $stmtM = $pdo->prepare("SELECT file_path FROM media WHERE id = ?");
                    $stmtM->execute([$media_id]);
                    $pathM = $stmtM->fetchColumn();
                    if ($pathM) {
                        $filePathM = __DIR__ . '/' . ltrim($pathM, '/');
                        if (is_file($filePathM)) {
                            @unlink($filePathM);
                        }
                        $stmtDelM = $pdo->prepare("DELETE FROM media WHERE id = ?");
                        $stmtDelM->execute([$media_id]);
                    }
                    echo json_encode(['success' => true]);
                }
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'ID de medio requerido']);
            }
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Acción no encontrada']);
        break;
}
