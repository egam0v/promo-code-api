<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = ['name', 'type', 'value', 'start_date', 'end_date', 'is_active'];

    public function promoCodes()
    {
        return $this->hasMany(PromoCode::class);
    }
}
