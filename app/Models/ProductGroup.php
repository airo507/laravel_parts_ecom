<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ProductGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($group) {
            if (empty($group->slug)) {
                $group->slug = Str::slug($group->name);
            }
        });

        static::saving(function (ProductGroup $group) {
            if (blank($group->slug) && filled($group->name)) {
                $group->slug = Str::slug($group->name);
            }
        });
    }


    public static function getRecordRouteKeyName(): ?string
    {
        if (request()->is('admin/*') || request()->is('filament/*')) {
            return 'id';
        }

        return 'slug';
    }

    public function spareParts()
    {
        return $this->hasMany(SparePart::class, 'group_id');
    }
}
