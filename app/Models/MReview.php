<?php

namespace App\Models;

use CodeIgniter\Model;

class MReview extends Model
{
    protected $table = 'review';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'id_member',
        'id_produk',
        'komentar'
    ];
}