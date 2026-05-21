<?php

namespace App\Controllers;

use App\Models\MProduk;

class ProdukController extends RestfulController
{
    public function list()
    {
        $model = new MProduk();

        $produk = $model->findAll();

        return $this->responseHasil(
            200,
            true,
            $produk
        );
    }

    public function detail($id)
    {
        $model = new MProduk();

        $produk = $model->find($id);

        if (!$produk) {
            return $this->responseHasil(
                404,
                false,
                'Produk tidak ditemukan'
            );
        }

        return $this->responseHasil(
            200,
            true,
            $produk
        );
    }
}