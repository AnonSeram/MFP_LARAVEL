<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'created_by',
    ];

    /**
     * Relasi ke pertanyaan (Question)
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Relasi ke assessment
     */
    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }
}
