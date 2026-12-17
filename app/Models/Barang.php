<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'nama_barang',
        'kategori',
        'merek',
        'ukuran',
        'satuan',
        'harga_jual',
        'stok',
    ];

    protected function casts(): array
    {
        return [
            'harga_jual' => 'integer',
            'stok' => 'integer',
        ];
    }

    public function getStokLabelAttribute(): string
    {
        return $this->stok . ' ' . $this->satuan;
    }

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_jual, 0, ',', '.');
    }
}
