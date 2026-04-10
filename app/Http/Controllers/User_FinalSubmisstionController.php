<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class User_FinalSubmisstionController extends Controller
{
    public function userFinalSubmit()
    {
        $user = auth()->user();
        // যদি আগে থেকেই submitted থাকে
        if ($user->status === 'submitted') {
            return back()->with('error', 'আপনি ইতিমধ্যে চূড়ান্তভাবে জমা দিয়েছেন।');
        }
        // draft থেকে submitted এ পরিবর্তন
        $user->update([
            'status' => 'submitted'
        ]);
        return back()->with('success', 'আপনার তথ্য চূড়ান্তভাবে জমা দেওয়া হয়েছে।');
    }
    public function addFile($id)
    {
        $employee = User::findOrFail($id);
        $employee->update(['status' => 'checked']);
        return back()->with('success', 'কর্মকর্তার প্রোফাইল প্রেরণ করা হয়েছে।');
    }
    // public function checked($id)
    // {
    //     $employee = User::findOrFail($id);
    //     $employee->update(['status' => 'checked']);
    //     return back()->with('success', 'কর্মকর্তার প্রোফাইল প্রেরণ করা হয়েছে।');
    // }
    // public function approve($id)
    // {
    //     $employee = User::findOrFail($id);
    //     $employee->update(['status' => 'approved']);
    //     return back()->with('success', 'কর্মকর্তার প্রোফাইল অনুমোদিত হয়েছে।');
    // }
    public function approve($id)
    {
        $employee = User::findOrFail($id);

        // User টেবিলের স্ট্যাটাস আপডেট
        $employee->update(['status' => 'approved']);

        // employee_personal_details টেবিলের স্ট্যাটাস ০ করা
        if ($employee->personalDetails) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->personalDetails->update(['status' => 0]);
        }
        if ($employee->jobPositions) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->jobPositions()->update(['status' => 0]);
        }
        if ($employee->promotions) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->promotions()->update(['status' => 0]);
        }
        if ($employee->higherScales) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->higherScales()->update(['status' => 0]);
        }
        if ($employee->leaveInfos) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->leaveInfos()->update(['status' => 0]);
        }
        if ($employee->bankAccounts) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->bankAccounts()->update(['status' => 0]);
        }
        if ($employee->jobInfo) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->jobInfo()->update(['status' => 0]);
        }
        if ($employee->children) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->children()->update(['status' => 0]);
        }
        if ($employee->familyInfo) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->familyInfo()->update(['status' => 0]);
        }
        if ($employee->payscale) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->payscale()->update(['status' => 0]);
        }
        if ($employee->presentAddress) { // এখানে আপনার রিলেশনশিপের নাম দিন
            $employee->presentAddress()->update(['status' => 0]);
        }

        return back()->with('success', 'কর্মকর্তার প্রোফাইল অনুমোদিত হয়েছে এবং ব্যক্তিগত তথ্য রিসেট হয়েছে।');
    }
    public function reject(Request $request, $id)
    {
        $request->validate(['reject_reason' => 'string|max:500']);
        $employee = User::findOrFail($id);
        $employee->update([
            'status' => 'rejected', // অথবা 'rejected' যদি আপনি আলাদা স্ট্যাটাস রাখতে চান
            // 'reject_reason' => $request->reject_reason // ডাটাবেজে এই কলামটি থাকতে হবে
        ]);
        return back()->with('success', 'প্রোফাইলটি রিজেক্ট করা হয়েছে।');
    }
}
