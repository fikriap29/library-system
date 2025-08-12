<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;   
use Illuminate\Support\Facades\Validator;

class LoanApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Loan::with(['book', 'librarian', 'member'])
            ->whereHas('librarian', function ($query) {
                $query->where('role', 'librarian');
            })
            ->orWhereHas('member', function ($query) {
                $query->where('role', 'member');
            })
            ->get();

        return response()->json(['data_loans' => $data], 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'librarian_id' => 'required|exists:users,id',
            'member_id' => 'required|exists:users,id',
            'loan_at' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors(),
            ], 422);
        }

        $loan = Loan::create($request->all());

        return response()->json([
            'status'  => 'success',
            'data'    => $loan,
        ], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'librarian_id' => 'required|exists:users,id',
            'member_id' => 'required|exists:users,id',
            'loan_at' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors(),
            ], 422);
        }

        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Loan record not found.',
            ], 404);
        }

        $loan->update($request->all());

        return response()->json([
            'status'  => 'success',
            'data'    => $loan,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function updateReturnedAt(Request $request, $id)
    {
        $request->validate([
            'returned_at' => 'nullable|date',
        ]);
 
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json([
                'error' => true,
                'message' => 'Loan record not found.'
            ], 404);
        }

        $loan->returned_at = $request->returned_at;
        $loan->save();

        return response()->json([
            'error' => false,
            'message' => 'Return date updated successfully.',
            'data' => $loan
        ], 200);
    }
}
