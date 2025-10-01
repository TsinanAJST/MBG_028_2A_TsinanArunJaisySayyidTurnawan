<?php
namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attempt()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // ambil user
        $user = (new UserModel())->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('err', 'Email tidak ditemukan');
        }

        // dataset dosen pakai md5 untuk password
        $valid = ($user['password'] === md5($password));
        // (kalau nanti kamu ubah ke bcrypt, ganti ke password_verify)

        if (!$valid) {
            return redirect()->back()->with('err', 'Password salah');
        }

        // set session
        session()->set([
            'uid'       => $user['id'],
            'role'      => $user['role'],    // 'gudang' atau 'dapur'
            'name'      => $user['name'],
            'logged_in' => true,
        ]);

        // redirect sesuai role
        if ($user['role'] === 'gudang') {
            return redirect()->to('/gudang/bahan');
        }
        return redirect()->to('/dapur/permintaan');
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
