<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;

class LoanController extends Controller
{
    public function index()
    {
        $data = Loan::all();
        return view('loans.index', compact('data'));
    }
}
