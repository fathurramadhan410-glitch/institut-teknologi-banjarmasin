<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $path = $request->file($field)->storePublicly($folder);

        $this->deletePortalImage($currentValue, $folder);

        return Storage::url($path);
    }

    protected function deletePortalImage(?string $value, string $folder): void
    {
        $path = PortalMedia::diskPath($value, $folder);

        if ($path !== null) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }
}
