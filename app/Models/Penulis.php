<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penulis extends Model
{
    protected $table = 'penulis';

    protected $fillable = ['nama', 'email', 'bio'];

    public function artikels()
    {
        return $this->hasMany(Artikel::class);
    }
}
