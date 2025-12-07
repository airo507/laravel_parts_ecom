<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'user_id',
        'spare_part_id',
        'quantity',
        'session_id'
    ];

    // Связь с пользователем
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Связь с запчастью
    public function sparePart()
    {
        return $this->belongsTo(SparePart::class);
    }
}
