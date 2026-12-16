<?php

namespace App\Traits;

use App\Models\Image;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HasImages
{
    public static function bootHasImages(): void
    {
        static::deleting(function ($model) {
            if (method_exists($model, 'isForceDeleting') && !$model->isForceDeleting()) {
                return;
            }
            $model->images()->each(fn($img) => $img->delete());
        });
    }
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('sort_order');
    }

    public function primaryImage(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable')->where('is_primary', true);
    }

    public function addImage(
        UploadedFile $file,
        string $folder = 'images',
        bool $primary = false,
        string $disk = 'public'
    ): Image {
        $path = $file->store($folder, $disk);

        if ($primary) {
            $this->images()->update(['is_primary' => false]);
        }

        return $this->images()->create([
            'path' => $path,
            'disk' => $disk,
            'is_primary' => $primary,
            'sort_order' => $this->images()->count(),
        ]);
    }

    public function setImage(UploadedFile $file, string $folder = 'images', string $disk = 'public'): Image
    {
        $this->image?->delete();

        return $this->image()->create([
            'path' => $file->store($folder, $disk),
            'disk' => $disk,
        ]);
    }
}