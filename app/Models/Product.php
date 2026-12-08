<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['kode','nama','kategori','stok','harga'];

    public function scopeAktif($q) { return $q->where('stok', '>', 0); }
}
