<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

if (! function_exists('store_media')) {

    function store_media(Model $model, $files, string $folder = 'uploads', string $disk = 'public')
    {
        if (empty($files) || ! method_exists($model, 'media')) {
            return null;
        }
        if (is_array($files)) {
            $savedMedia = [];
            foreach ($files as $file) {
                $savedMedia[] = store_media($model, $file, $folder, $disk);
            }
            return $savedMedia;
        }
        if ($files instanceof UploadedFile) {
            if (!$files->isValid()) {
                return null;
            }

            $path = $files->store($folder, $disk);

            return $model->media()->create([
                'file_name' => $files->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $files->getMimeType(),
                'file_type' => explode('/', $files->getMimeType())[0],
            ]);
        }

        return null;
    }
}

if (! function_exists('delete_media')) {

    function delete_media(Model $model, string $disk = 'public')
    {
        if (! method_exists($model, 'media')) {
            return;
        }
        $medias = $model->media()->get();

        foreach ($medias as $media) {
            if (Storage::disk($disk)->exists($media->file_path)) {
                Storage::disk($disk)->delete($media->file_path);
            }
            $media->delete();
        }
    }
}

if (! function_exists('update_media')) {

    function update_media(Model $model, $files, string $folder = 'uploads', bool $replace = true, string $disk = 'public')
    {
        if ($replace) {
            delete_media($model, $disk);
        }
        return store_media($model, $files, $folder, $disk);
    }
}
