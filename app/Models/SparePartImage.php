<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class SparePartImage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'spare_part_id',
        'alt',
        'file_path',
    ];

    public function getImageUrlAttribute(): string
    {
        if ($this->file_path && Storage::exists($this->file_path)) {
            return Storage::url($this->file_path);
        }

        return asset('images/no-image.png');
    }

    /**
     * Проверить есть ли реальное изображение
     */
    public function getHasImageAttribute(): bool
    {
        return !empty($this->file_path) && Storage::exists($this->file_path);
    }

    /**
     * Отношение к запчасти
     */
    public function sparePart()
    {
        return $this->belongsTo(SparePart::class);
    }
}
