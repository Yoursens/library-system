<?php

namespace App\Controllers;

use App\Models\LoanModel;
use App\Models\BookModel;

class Loans extends BaseController
{
    public function index()
    {
        $loanModel = new LoanModel();
        $bookModel = new BookModel();
        $memberModel = new \App\Models\MemberModel();

        $loans = $loanModel->findAll();
        $processedLoans = [];

        foreach ($loans as $loan) {
            $book = $bookModel->find($loan['book_id']);
            $member = $memberModel->find($loan['member_id']);
            $processedLoans[] = [
                'id' => $loan['id'],
                'title' => $book['title'] ?? 'Unknown',
                'name' => $member['name'] ?? 'Unknown',
                'borrow_date' => $loan['borrow_date'],
                'return_date' => $loan['return_date'],
            ];
        }

        return view('loans', ['loans' => $processedLoans]);
    }

    public function borrow()
    {
        $loanModel = new LoanModel();
        $bookModel = new BookModel();

        $book_id = $this->request->getPost('book_id');
        $member_id = $this->request->getPost('member_id');

        $loanModel->save([
            'book_id' => $book_id,
            'member_id' => $member_id,
            'borrow_date' => date('Y-m-d'),
        ]);

        $bookModel->update($book_id, ['status' => 'Borrowed']);

        return redirect()->to('/loans')->with('message', 'Book borrowed successfully!');
    }

    public function returnBook($id)
    {
        $loanModel = new LoanModel();
        $bookModel = new BookModel();

        $loan = $loanModel->find($id);
        if ($loan) {
            $loanModel->update($id, ['return_date' => date('Y-m-d')]);
            $bookModel->update($loan['book_id'], ['status' => 'Available']);
        }

        return redirect()->to('/loans')->with('message', 'Book returned successfully!');
    }
}
