<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

trait UploadsPortalMedia
{
    protected function syncPortalImage(
        array $data,
        Request $request,
        string $field,
        string $column,
        string $folder,
        ?string $currentValue = null
    ): array {
        unset($data[$field]);

        if ($request->hasFile($field)) {
            $data[$column] = $this->storePortalImage($request, $field, $folder, $currentValue);
        }

        return $data;
    }

    protected function storePortalImage(
        Request $request,
        string $field,
        string $folder,
        ?string $currentValue = null
    ): string {
        $disk = config('filesystems.default');

        try {
            $path = $request->file($field)->storePublicly($folder);

            if ($path === false || $path === '') {
                throw new \RuntimeException("Gagal menyimpan berkas ke disk '{$disk}' pada folder '{$folder}'.");
            }

            $url = Storage::disk($disk)->url($path);

            if (!$url) {
                throw new \RuntimeException("Gagal memperoleh URL publik untuk '{$path}' pada disk '{$disk}'.");
            }
        } catch (Throwable $e) {
            report($e);
            error_log('[portal-media] Gagal upload ' . $folder . ': ' . $e->getMessage());
            throw $e;
        }

        $this->deletePortalImage($currentValue, $folder);

        return $url;
    }

    protected function deletePortalImage(?string $value, string $folder): void
    {
        $path = PortalMedia::diskPath($value, $folder);

        if ($path === null) {
            return;
        }

        try {
            Storage::disk(config('filesystems.default'))->delete($path);
        } catch (Throwable $e) {
            report($e);
            error_log('[portal-media] Gagal hapus gambar lama ' . $path . ': ' . $e->getMessage());
        }
    }

    protected function portalUploadFailure(Request $request, Throwable $e, string $label = 'gambar'): \Illuminate\Http\RedirectResponse
    {
        report($e);
        error_log('[portal-media] Gagal menyimpan ' . $label . ': ' . $e->getMessage());

        return redirect()->back()->withInput()->with(
            'error',
            'Gagal mengunggah ' . $label . ' ke penyimpanan. Periksa koneksi storage lalu coba lagi.'
        );
    }
}
