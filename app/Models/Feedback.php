<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $fillable = [
        'aspiration_id',
        'komentar'
    ];

    public function aspiration() {
        return $this->belongsTo(Aspiration::class);
    }
}
