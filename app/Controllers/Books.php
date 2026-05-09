<?php

namespace App\Controllers;

use App\Models\BookModel;

class Books extends BaseController
{
    public function index()
    {
        $model = new BookModel();
        $data['books'] = $model->findAll();
        return view('books', $data);
    }

    public function add()
    {
        return view('add_book');
    }

    public function save()
    {
        $model = new BookModel();
        $model->save([
            'title'  => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'),
            'isbn'   => $this->request->getPost('isbn'),
            'genre'  => $this->request->getPost('genre'),
            'status' => 'Available',
        ]);
        return redirect()->to('/books')->with('message', 'Book added successfully!');
    }

    public function delete($id)
    {
        $model = new BookModel();
        $model->delete($id);
        return redirect()->to('/books')->with('message', 'Book deleted successfully!');
    }
}
