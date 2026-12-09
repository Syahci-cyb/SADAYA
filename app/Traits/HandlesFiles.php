<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesFiles
{
    protected static function bootHandlesFiles(): void
    {
        static::saving(function (Model $model) {
            foreach ($model->getUploadFields() as $field => $config) {
                $file = $model->getAttribute($field);
                if (empty($file)) {
                    continue;
                }

                $disk = $config['disk'] ?? 'uploads';
                $convertedPath = $model->convertToWebp($file, $disk);

                if ($convertedPath && $convertedPath !== $file) {
                    $model->setAttribute($field, $convertedPath);
                }
            }
        });

        static::updating(function (Model $model) {
            foreach ($model->getUploadFields() as $field => $config) {
                $disk = $config['disk'] ?? 'uploads';
                $oldFile = $model->getOriginal($field);
                $newFile = $model->getAttribute($field);

                if ($oldFile && $oldFile !== $newFile) {
                    $model->deleteFileFromDisk($oldFile, $disk);
                }
            }
        });

        static::deleting(function (Model $model) {
            foreach ($model->getUploadFields() as $field => $config) {
                $disk = $config['disk'] ?? 'uploads';
                $file = $model->getAttribute($field);
                if ($file) {
                    $model->deleteFileFromDisk($file, $disk);
                }
            }
        });
    }

    public function getUploadFields(): array
    {
        return property_exists($this, 'uploadFields') ? $this->uploadFields : [];
    }

    protected function convertToWebp(string $filePath, string $disk): ?string
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        if ($extension === 'webp') {
            return null;
        }

        $validTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($extension, $validTypes)) {
            return null;
        }

        try {
            $storage = Storage::disk($disk);
            $fullPath = $storage->path($filePath);

            if (!file_exists($fullPath)) {
                return null;
            }

            $imageInfo = @getimagesize($fullPath);
            if ($imageInfo === false) {
                return null;
            }

            $src = match ($imageInfo['mime']) {
                'image/jpeg' => @imagecreatefromjpeg($fullPath),
                'image/png' => @imagecreatefrompng($fullPath),
                'image/gif' => @imagecreatefromgif($fullPath),
                default => null,
            };

            if (!$src) {
                return null;
            }

            $webpFilename = pathinfo($filePath, PATHINFO_FILENAME) . '.webp';
            $directory = dirname($filePath);
            $webpPath = ($directory === '.') ? $webpFilename : $directory . '/' . $webpFilename;
            $webpFullPath = $storage->path($webpPath);

            $result = imagewebp($src, $webpFullPath, 80);
            imagedestroy($src);

            if ($result) {
                $storage->delete($filePath);
                return $webpPath;
            }

            return null;
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }

    protected function deleteFileFromDisk(?string $file, string $disk): void
    {
        if (empty($file)) {
            return;
        }

        try {
            $storage = Storage::disk($disk);
            if ($storage->exists($file)) {
                $storage->delete($file);
            }

            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if ($extension !== 'webp') {
                $webpPath = preg_replace('/\.[^.]+$/', '.webp', $file);
                if ($storage->exists($webpPath)) {
                    $storage->delete($webpPath);
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
