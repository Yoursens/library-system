<?php
namespace App\Controllers;

class Home extends BaseController
{
    // Public landing page
    public function landing()
    {
        return view('index');
    }

    // After login dashboard
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $role = session()->get('role');

        if ($role === 'admin') {
            return view('admin/dashboard');
        }

        return view('user/dashboard');
    }
}