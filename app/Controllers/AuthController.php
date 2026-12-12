<?php

namespace App\Controllers;

use App\Services\AuthSession;
use App\Services\ShopService;

class AuthController extends BaseController
{
    public function __construct(
        private readonly ShopService $shopService = new ShopService(),
        private readonly AuthSession $authSession = new AuthSession()
    ) {
    }

    public function loginForm()
    {
        if ($user = $this->authSession->currentUser($this->response)) {
            return redirect()->to($this->authSession->homePathForRole($user['role']));
        }

        return view('auth/login', [
            'title'          => 'Masuk — ShopEase',
            'prefillEmail'   => session()->getFlashdata('registered_email') ?? old('email', ''),
            'isDemoLocalEnv' => ENVIRONMENT !== 'production',
        ]);
    }

    public function registerForm()
    {
        if ($user = $this->authSession->currentUser($this->response)) {
            return redirect()->to($this->authSession->homePathForRole($user['role']));
        }

        return view('auth/register', [
            'title' => 'Daftar Akun — ShopEase',
        ]);
    }

    public function register()
    {
        $result = $this->shopService->registerCustomer($this->request->getPost());

        if (! $result['ok']) {
            return redirect()->back()->withInput()->with('errors', $result['errors']);
        }

        return redirect()
            ->to('/login')
            ->with('registered_email', $result['user']['email'])
            ->with('success', 'Registrasi berhasil! Silakan masuk menggunakan akun baru Anda.');
    }

    public function login()
    {
        $email    = (string) $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');
        $remember = (bool) $this->request->getPost('remember');

        $result = $this->shopService->attemptLogin($email, $password, $this->request->getIPAddress());

        if (! $result['ok']) {
            return redirect()->back()->withInput()->with('error', $result['message']);
        }

        $this->authSession->login($result['user'], $remember, $this->response);

        return redirect()->to($this->authSession->homePathForRole($result['user']['role']));
    }

    public function logout()
    {
        $this->authSession->logout($this->response);

        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sesi.');
    }

    public function account()
    {
        $user = $this->authSession->currentUser($this->response);

        return view('account/index', [
            'title' => 'Akun Saya — ShopEase',
            'user'  => $user,
        ]);
    }

    public function management(string $section = 'admin')
    {
        $user = $this->authSession->currentUser($this->response);

        return view('admin/dashboard', [
            'title'   => 'Pusat Pengelolaan — ShopEase',
            'user'    => $user,
            'section' => $section,
        ]);
    }

    public function apiSession()
    {
        $user = $this->authSession->currentUser($this->response);
        if ($user === null) {
            return $this->response->setStatusCode(401)->setJSON(['authenticated' => false]);
        }

        return $this->response->setJSON([
            'authenticated' => true,
            'user'          => [
                'id_user' => $user['id_user'],
                'nama'    => $user['nama'],
                'email'   => $user['email'],
                'role'    => $user['role'],
            ],
        ]);
    }
}
