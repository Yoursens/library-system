<?php

namespace App\Controllers;

use App\Models\MemberModel;

class Members extends BaseController
{
    public function index()
    {
        $model = new MemberModel();
        $data['members'] = $model->findAll();
        return view('members', $data);
    }

    public function add()
    {
        return view('add_member');
    }

    public function save()
    {
        $model = new MemberModel();
        $model->save([
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ]);
        return redirect()->to('/members')->with('message', 'Member added successfully!');
    }

    public function delete($id)
    {
        $model = new MemberModel();
        $model->delete($id);
        return redirect()->to('/members')->with('message', 'Member deleted successfully!');
    }
}
