<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BankAccount;
use App\Models\user;
use DeepCopy\f001\A;
//use Illuminate\Container\Attributes\Auth
use Illuminate\Support\Facades\Auth;

class BankAccountController extends Controller
{
    public function index()
    {
        //
    }
    public function create()
    {
        // dd($user->id);
        $user = Auth::user()->id;
        //dd($user);
        $bankInfo = BankAccount::where('user_id', $user)
            ->latest()
            ->get();
        // dd($bankInfo);
        return view('user.createForm.bankInfo_form', compact('user', 'bankInfo'));
    }
    public function store(Request $request)
    {
        // ১. ভ্যালিডেশন (ব্লেড ফাইলের input 'name' অনুযায়ী)
        $request->validate([
            'bank_name'      => 'required|string|max:100',
            'branch_name'    => 'required|string|max:100',
            'routing_number' => 'required|string|max:20', // ব্লেডে আপনি required দিয়েছেন
            'account_name'   => 'required|string|max:150',
            'account_number' => 'required|string|max:50',
            'account_type'   => 'required|in:savings,current',
        ]);

        $user = Auth::user();

        // ২. আপডেট অথবা ক্রিয়েট (updateOrCreate)
        // 'id' ফিল্ডের মাধ্যমে চেক করা হচ্ছে এটি নতুন ডাটা নাকি পুরাতন ডাটা আপডেট
        $bankAccount = BankAccount::updateOrCreate(
            [
                'id'      => $request->bank_info_id, // হিডেন ইনপুট ফিল্ড থেকে আসা আইডি
                'user_id' => $user->id,
            ],
            [
                'bank_name'      => $request->bank_name,
                'branch_name'    => $request->branch_name,
                'routing_number' => $request->routing_number,
                'account_name'   => $request->account_name,
                'account_number' => $request->account_number,
                'account_type'   => $request->account_type,
            ]
        );

        if ($bankAccount->wasRecentlyCreated) {
            $msg = 'ব্যাংক তথ্য সফলভাবে সংরক্ষণ করা হয়েছে।';
        } elseif ($bankAccount->wasChanged()) {
            $msg = 'ব্যাংক তথ্য সফলভাবে আপডেট করা হয়েছে।';
        } else {
            $msg = 'কোনো পরিবর্তন করা হয়নি।';
        }

        return redirect()->back()->with('success', $msg);
    }
    public function show()
    {
        /** @var \App\Models\User $user */ // এই লাইনটি Undefined Method এরর দূর করবে

        $user = Auth::user();

        $banks = $user->bankAccounts()->get();
        // dd($banks);
        return view('user.viewForm.bankInfo_view', compact('banks'));
    }
    public function destroy($id)
    {

        // $info = \App\Models\EmployeeJobInfo::where('user_id', auth()->id())->findOrFail($id);
        // $info->delete();
        // return back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');

        $bankAccountId = $id;
        //  dd($bankAccountId);
        $bankAccount = BankAccount::find($bankAccountId);

        if (!$bankAccount) {
            return response()->json(['message' => 'Bank account not found.'], 404);
        }

        $bankAccount->delete();
        return back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');

        //return response()->json(['message' => 'Bank account deleted successfully.']);
    }
}
