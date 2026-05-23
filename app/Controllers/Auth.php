<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PembinaModel;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $userModel = new UserModel();
        $user = $userModel->findByUsername($username);

        if (!$user) {
            return redirect()->to('/')->with('error', 'ID tidak ditemukan!');
        }

        session()->set([
            'user_id'  => $user['id'],
            'username' => $user['username'],
            'nama'     => $user['nama'],
            'role'     => $user['role'],
            'logged_in'=> true,
        ]);

        if ($user['role'] === 'admin') {
            return redirect()->to('/dashboard');
        }

        return redirect()->to('/pembina/ekskul');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}