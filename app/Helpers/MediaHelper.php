<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

if (! function_exists('store_media')) {

    function store_media(Model $model, $file, string $folder = 'uploads', string $disk = 'public')
    {
        if (! $file || ! method_exists($model, 'media')) {
            return null;
        }

        if (method_exists($file, 'isValid') && ! $file->isValid()) {
            return null;
        }

        $path = $file->store($folder, $disk);

        return $model->media()->create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
        ]);
    }
}

if (! function_exists('delete_old_media')) {

    function delete_old_media(Model $model, string $disk = 'public')
    {
        if (! method_exists($model, 'media')) {
            return;
        }

        $old = $model->media()->first();
        if ($old) {
            Storage::disk($disk)->delete($old->file_path);
            $old->delete();
        }
    }
}

if (! function_exists('update_media')) {

    function update_media(Model $model, $file, string $folder = 'uploads', string $disk = 'public')
    {
        if (! $file || ! method_exists($model, 'media')) {
            return null;
        }

        if (method_exists($file, 'isValid') && ! $file->isValid()) {
            return null;
        }
        $old = $model->media()->first();
        $path = $file->store($folder, $disk);
        $new = $model->media()->create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
        ]);
        if ($old) {
            Storage::disk($disk)->delete($old->file_path);
            $old->delete();
        }

        return $new;
    }
}
