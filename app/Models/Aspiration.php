<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'deskripsi',
        'status',
        'foto',
        'foto_perbaikan',
        'komentar'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function feedbacks() {
        return $this->hasMany(Feedback::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }
}
