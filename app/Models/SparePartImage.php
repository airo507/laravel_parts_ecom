<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SparePartImage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'spare_part_id',
        'alt',
        'file_path',
    ];
}
