<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'title',
        'description',
        'scale_min',
        'scale_max',
    ];

    /**
     * Relasi ke Template induknya
     */
    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    /**
     * Relasi ke jawaban/respons pengguna
     */
    public function responseItems()
    {
        return $this->hasMany(ResponseItem::class);
    }
}
