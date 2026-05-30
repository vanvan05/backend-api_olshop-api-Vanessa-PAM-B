<?php

namespace App\Models;

use CodeIgniter\Model;

class MPesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    protected $allowedFields = [
        'id_member',
        'id_produk',
        'jumlah_item',
        'total_harga',
        'jenis_pembayaran',
        'tanggal_pesan',
        'tanggal_sampai'
    ];
}