<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Payment extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $payments = Payment::latest()->get();
        return view('payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('payments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'student_id' => 'required|numeric',
            'receipt_number' => 'required|unique:payments,receipt_number',
            'amount' => 'required|numeric',
            'bank_name' => 'required'

        ]);
        Payment::create([
            'student_id' => $request->student_id,
            'receipt_number' => $request->receipt_number,
            'amount' => $request->amount,
            'bank_name' => $request->bank_name,
            'status' => 'pending',
        ]);

        return redirect()->route('payments.index')->with('success', 'Malipo yamehifadhiwa, bado uthibitisho!');
    }

    public function verify(Payment $payment)
    {
        $payment->update(['status' => 'verified']);
        return back()->with('success', 'Malipo yamethibitishwa!');
    }

    public function reject(Payment $payment)
    {
        $payment->update(['status' => 'rejected']);
        return back()->with('success', 'Malipo yamekataliwa!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
