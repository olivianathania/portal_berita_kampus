<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $fillable = [
        'kategori_id', 'penulis_id', 'judul', 'isi', 'status', 'tanggal_terbit',
    ];
	
	protected $casts = [
    'tanggal_terbit' => 'date',
	];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function penulis()
    {
        return $this->belongsTo(Penulis::class);
    }

    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }
}
