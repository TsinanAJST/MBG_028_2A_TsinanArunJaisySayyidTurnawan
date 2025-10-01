namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController {
    public function login() {
        return view('auth/login');
    }

    public function attempt() {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = (new UserModel())->where('email', $email)->first();
        if (!$user) return redirect()->back()->with('err','Email tidak ditemukan');

        // CATATAN: data dosen pakai md5. Supaya cepat jalan:
        $ok = (isset($user['password']) && $user['password'] === md5($password));

        // (opsional lebih aman) kalau kamu ganti seeder ke bcrypt:
        // $ok = password_verify($password, $user['password']);

        if (!$ok) return redirect()->back()->with('err','Password salah');

        session()->set([
            'uid'  => $user['id'],
            'role' => $user['role'],
            'name' => $user['name'],
            'logged_in' => true,
        ]);
        return $user['role']==='gudang' ? redirect()->to('/gudang/bahan') : redirect()->to('/dapur/permintaan');
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/login');
    }
}
