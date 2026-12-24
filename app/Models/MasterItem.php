<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'harga_beli',
        'laba',
        'supplier',
        'jenis',
        'foto',
    ];

    public function kategoriItems()
    {
        return $this->belongsToMany(KategoriItem::class, 'kategori_item_master_item')
            ->withTimestamps();
    }

    public function getHargaJualAttribute()
    {
        return round($this->harga_beli + $this->harga_beli * $this->laba / 100);
    }

    public function getFotoUrlAttribute()
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }
}
