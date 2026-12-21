<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;

class PaymentController extends Controller
{
    // ------------------ List ------------------
    public function index()
    {
        $methods = PaymentMethod::latest()->get();
        return view('admin.payments.index', compact('methods'));
    }

    // ------------------ Show single ------------------
    public function show(PaymentMethod $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    // ------------------ Create Form ------------------
    public function create()
    {
        return view('admin.payments.create');
    }

    // ------------------ Store ------------------
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:payment_methods,name',
            'status' => 'nullable|boolean'
        ]);

        $status = $request->has('status') ? true : false;

        PaymentMethod::create([
            'name' => $request->name,
            'status' => $status
        ]);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment Method created successfully.');
    }

    // ------------------ Edit Form ------------------
    public function edit(PaymentMethod $payment)
    {
        return view('admin.payments.edit', compact('payment'));
    }

    // ------------------ Update ------------------
    public function update(Request $request, PaymentMethod $payment)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:payment_methods,name,'.$payment->id,
            'status' => 'nullable|boolean'
        ]);

        $payment->update([
            'name' => $request->name,
            'status' => $request->status ? true : false
        ]);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment Method updated successfully.');
    }

    // ------------------ Delete ------------------
    public function destroy(PaymentMethod $payment)
    {
        $payment->delete();
        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment Method deleted successfully.');
    }
}