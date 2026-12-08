<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['nomor','user_id','total','tanggal'];
    protected $casts = ['tanggal' => 'datetime'];

    public function items() { return $this->hasMany(SaleItem::class); }
    public function kasir() { return $this->belongsTo(User::class, 'user_id'); }

    public function scopePeriode($q, $dari, $sampai)
    {
        return $q->whereDate('tanggal', '>=', $dari)->whereDate('tanggal', '<=', $sampai);
    }
}
