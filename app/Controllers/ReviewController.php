<?php

namespace App\Controllers;

use App\Models\MLogin;
use App\Models\MReview;
use App\Models\MProduk;

class ReviewController extends RestfulController
{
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
            'komentar' => $this->request->getVar('komentar')
        ];

        $reviewModel = new MReview();

        $reviewModel->insert($data);

        return $this->responseHasil(
            200,
            true,
            'Review berhasil ditambahkan'
        );
    }

    public function list($id_produk)
    {
        $reviewModel = new MReview();

        $review = $reviewModel
            ->select('
                review.id,
                review.id_member,
                review.komentar,
                review.created_at,
                member.nama
            ')
            ->join(
                'member',
                'member.id = review.id_member'
            )
            ->where('review.id_produk', $id_produk)
            ->orderBy('review.id', 'DESC')
            ->findAll();

        return $this->responseHasil(
            200,
            true,
            $review
        );
    }

    public function hapus($id)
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

        $reviewModel = new MReview();

        $review = $reviewModel->find($id);

        if (!$review) {
            return $this->responseHasil(
                404,
                false,
                'Review tidak ditemukan'
            );
        }

        if (
            $review['id_member']
            != $cekToken['member_id']
        ) {
            return $this->responseHasil(
                403,
                false,
                'Tidak bisa menghapus review orang lain'
            );
        }

        $reviewModel->delete($id);

        return $this->responseHasil(
            200,
            true,
            'Review berhasil dihapus'
        );
    }
}