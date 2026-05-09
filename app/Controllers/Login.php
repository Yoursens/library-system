<?php
namespace App\Controllers;

class Login extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function auth()
    {
        $role     = $this->request->getPost('role');
        $password = $this->request->getPost('password');

        if ($role === 'admin') {
            $username = $this->request->getPost('username');
            if ($username === 'admin' && $password === 'admin123') {
                session()->set('isLoggedIn', true);
                session()->set('role', 'admin');
                return redirect()->to('/dashboard')->with('message', 'Welcome, Curator.'); // ✅ fixed
            } else {
                return redirect()->to('/login')->with('error', 'Invalid Curator Credentials. Access Denied.');
            }
        } else {
            $email = $this->request->getPost('email');
            if ($email === 'user@example.com' && $password === 'user123') {
                session()->set('isLoggedIn', true);
                session()->set('role', 'user');
                return redirect()->to('/dashboard')->with('message', 'Welcome, Scholar.'); // ✅ fixed
            } else {
                return redirect()->to('/login')->with('error', 'Invalid Member Credentials. Access Denied.');
            }
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}