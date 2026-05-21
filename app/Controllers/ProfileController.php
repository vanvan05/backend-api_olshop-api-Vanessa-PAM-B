<?php

namespace App\Controllers;

use App\Models\MLogin;
use App\Models\MMember;

class ProfileController extends RestfulController
{
    public function profile()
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

        $memberModel = new MMember();

        $member = $memberModel
            ->find($cekToken['member_id']);

        $data = [
            'id' => $member['id'],
            'nama' => $member['nama'],
            'email' => $member['email'],
            'nomor_telepon' => $member['nomor_telepon'],
            'kota' => $member['kota'],
            'alamat' => $member['alamat'],
        ];

        return $this->responseHasil(
            200,
            true,
            $data
        );
    }

    public function updateProfile()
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

        $input = $this->request->getRawInput();

        $data = [
            'nomor_telepon' => $input['nomor_telepon'],
            'kota' => $input['kota'],
            'alamat' => $input['alamat'],
        ];

        $memberModel = new MMember();

        $memberModel->update(
            $cekToken['member_id'],
            $data
        );

        $member = $memberModel->find(
            $cekToken['member_id']
        );

        return $this->responseHasil(
            200,
            true,
            $member
        );
    }
}