<?php

namespace App\Controllers;

use App\Models\MRegistrasi;
use App\Controllers\RestfulController;

class RegistrasiController extends RestfulController
{
    public function registrasi()
    {
        $data = [
            'nama' => $this->request->getVar('nama'),
            'email' => $this->request->getVar('email'),

            'password' => password_hash(
                $this->request->getVar('password'),
                PASSWORD_DEFAULT
            ),

            'nomor_telepon' => $this->request->getVar('nomor_telepon'),
            'kota' => $this->request->getVar('kota'),
            'alamat' => $this->request->getVar('alamat'),
        ];

        $model = new MRegistrasi();

        $model->save($data);

        return $this->responseHasil(
            201,
            true,
            'Registrasi berhasil'
        );
    }
}