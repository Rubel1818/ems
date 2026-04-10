<?php

namespace App\Http\Controllers;

use App\Models\PayScale;
use Illuminate\Http\Request;

class PayScaleController extends Controller
{

    public function index()
    {
        $payScales = PayScale::all();
        return view('payScale.create', compact('payScales'));
    }
    // CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'grade' => 'required|integer|min:10|max:20|unique:pay_scales,grade',
            'basic' => 'required|integer',
            'start_salary' => 'required|integer',
            'end_salary' => 'required|integer|gte:start_salary',
        ]);

        PayScale::create($data);

        return back()->with('success', 'Pay scale added successfully');
    }
    public function edit(PayScale $payScale)
    {
        return view('payScale.update', compact('payScale'));
    }
    // UPDATE
    public function update(Request $request, PayScale $payScale)
    {
        $data = $request->validate([
            'start_salary' => 'required|integer',
            'end_salary' => 'required|integer|gte:start_salary',
        ]);

        $payScale->update($data);

        return back()->with('success', 'Pay scale updated successfully');
    }

    // DELETE
    public function destroy(PayScale $payScale)
    {
        $payScale->delete();

        return back()->with('success', 'Pay scale deleted successfully');
    }
}
