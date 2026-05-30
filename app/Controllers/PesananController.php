<?php

namespace App\Controllers;

use App\Models\MLogin;
use App\Models\MPesanan;
use App\Models\MProduk;

class PesananController extends RestfulController
{
    public function list()
    {
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);

        $loginModel = new MLogin();

        $cekToken = $loginModel
            ->where('auth_key', $token)
            ->first();

        if (!$cekToken) {
            return $this->responseHasil(
                401,
                false,
                'Token tidak valid'
            );
        }

        $pesananModel = new MPesanan();

        $pesanan = $pesananModel
            ->select('
                produk.nama_produk,
                pesanan.jumlah_item,
                pesanan.total_harga,
                pesanan.tanggal_sampai
            ')
            ->join(
                'produk',
                'produk.id = pesanan.id_produk'
            )
            ->where(
                'pesanan.id_member',
                $cekToken['member_id']
            )
            ->orderBy(
                'pesanan.id_pesanan',
                'DESC'
            )
            ->findAll();

        return $this->responseHasil(
            200,
            true,
            $pesanan
        );
    }

    public function create()
    {
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);

        $loginModel = new MLogin();

        $cekToken = $loginModel
            ->where('auth_key', $token)
            ->first();

        if (!$cekToken) {
            return $this->responseHasil(
                401,
                false,
                'Token tidak valid'
            );
        }

        $idProduk = $this->request->getVar('id_produk');

        $produkModel = new MProduk();

        $produk = $produkModel->find($idProduk);

        if (!$produk) {
            return $this->responseHasil(
                404,
                false,
                'Produk tidak ditemukan'
            );
        }

        $data = [
            'id_member' => $cekToken['member_id'],
            'id_produk' => $idProduk,
            'jumlah_item' => $this->request->getVar('jumlah_item'),
            'total_harga' => $this->request->getVar('total_harga'),
            'jenis_pembayaran' => $this->request->getVar('jenis_pembayaran'),
            'tanggal_pesan' => date('Y-m-d H:i:s'),
            'tanggal_sampai' => $this->request->getVar('tanggal_sampai')
        ];

        $pesananModel = new MPesanan();

        $pesananModel->insert($data);

        return $this->responseHasil(
            200,
            true,
            'Pesanan berhasil dibuat'
        );
    }
}