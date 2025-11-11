<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assessment_id',
        'score_depresi',
        'score_kecemasan',
        'score_stres',
        'summary',
    ];

    public function items()
    {
        return $this->hasMany(ResponseItem::class);
    }

    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }
}
