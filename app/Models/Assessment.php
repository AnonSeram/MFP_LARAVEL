<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = ['template_id', 'title', 'is_active'];

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function responses()
    {
        return $this->hasMany(Response::class);
    }
}
