<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class SparePart extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'part_number',
        'description',
        'manufacturer_id',
        'group_id',
        'weight',
        'size',
        'condition',
        'equipment__model_id',
        'car_brand_id',
        'quantity',
        'location',
        'price'
    ];


    public function images(): HasMany
    {
        return $this->hasMany(SparePartImage::class, 'spare_part_id');
    }

    public function product_group(): BelongsTo
    {
        return $this->belongsTo(ProductGroup::class, 'group_id');
    }

    public function equipmentModels()
    {
        return $this->belongsToMany(EquipmentModel::class, 'equipment_model_spare_part');
    }

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class, 'manufacturer_id'); // Если внешний ключ называется manufacturer_id
    }

    public function carBrand()
    {
        return $this->belongsTo(CarBrand::class, 'car_brand_id');
    }

    public function getImageUrlAttribute(): string
    {
        $firstImage = $this->images->whereNotNull('file_path')->first();

        if ($firstImage && Storage::exists($firstImage->file_path)) {
            return Storage::url($firstImage->file_path);
        }

        return asset('images/no-photos.png');
    }

    public function getFormattedPriceAttribute(): string
    {
        if (!$this->price) return '—';

        return number_format($this->price / 100, 2, ',', ' ') . ' ₽';
    }
}
