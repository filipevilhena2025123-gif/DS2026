<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MundialMatch extends Model
{
    protected $table = 'mundial_matches';

    protected $fillable = [
        'name',
        'estimated_price',
        'paid_price',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

