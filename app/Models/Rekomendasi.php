<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekomendasi extends Model
{
    protected $guarded = [];

    public function varietas()
    {
        return $this->belongsTo(VarietasPadi::class, 'varietas_padi_id');
    }
}
