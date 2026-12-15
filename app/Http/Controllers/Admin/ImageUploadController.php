<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Throwable;

class ImageUploadController extends Controller
{
    /**
     * Handle image upload from CKEditor 4 or TinyMCE.
     *
     * Guarda la imagen directamente en public/uploads/editor-images/ para evitar
     * problemas con el symlink de storage en hosting compartido.
     *
     * CKEditor 4 espera una respuesta HTML con:
     *   <script>window.parent.CKEDITOR.tools.callFunction(funcNum, url, errorMsg);</script>
     * TinyMCE espera JSON: { "location": url } o { "error": errorMsg }.
     */
    public function upload(Request $request)
    {
        $isTinyMce = $request->query('editor') === 'tinymce';
        $funcNum = $request->query('CKEditorFuncNum', '0');
        $fieldName = $isTinyMce && $request->hasFile('file') ? 'file' : 'upload';

        try {
            if (!$request->hasFile($fieldName) || !$request->file($fieldName)->isValid()) {
                return $this->uploadErrorResponse($isTinyMce, $funcNum, 'No se recibió ningún archivo válido.');
            }

            $file = $request->file($fieldName);

            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower($file->getClientOriginalExtension());
            if (!in_array($ext, $allowed)) {
                return $this->uploadErrorResponse($isTinyMce, $funcNum, 'Tipo de archivo no permitido. Use: JPG, PNG, GIF o WEBP.');
            }

            if ($file->getSize() > 5 * 1024 * 1024) {
                return $this->uploadErrorResponse($isTinyMce, $funcNum, 'El archivo supera el tamaño máximo permitido (5 MB).');
            }

            // Guardar directamente en public/uploads/editor-images/ (sin symlink)
            $uploadDir = public_path('uploads/editor-images');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = uniqid('img_') . '.' . $ext;
            $file->move($uploadDir, $filename);

            // URL pública usando el host real de la petición (no APP_URL, que puede diferir)
            $url = $request->getSchemeAndHttpHost() . '/uploads/editor-images/' . $filename;

            if ($isTinyMce) {
                return response()->json(['location' => $url]);
            }

            return $this->ckResponse($funcNum, $url, '');

        } catch (Throwable $e) {
            return $this->uploadErrorResponse($isTinyMce, $funcNum, 'Error: ' . $e->getMessage());
        }
    }

    private function uploadErrorResponse(bool $isTinyMce, string $funcNum, string $errorMsg)
    {
        if ($isTinyMce) {
            return response()->json(['error' => $errorMsg], 422);
        }

        return $this->ckResponse($funcNum, '', $errorMsg);
    }

    private function ckResponse(string $funcNum, string $url, string $errorMsg): \Illuminate\Http\Response
    {
        $url      = addslashes($url);
        $errorMsg = addslashes($errorMsg);

        return response(
            "<script>window.parent.CKEDITOR.tools.callFunction({$funcNum}, '{$url}', '{$errorMsg}');</script>"
        )->header('Content-Type', 'text/html');
    }
}
