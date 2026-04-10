<?php

namespace App\Http\Controllers\Employee\Job;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeLeaveInfo;
use App\Models\User;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveInfoController extends Controller
{
    public function create()
    {
        $userId = Auth::user()->id;
        $leaveInfos = EmployeeLeaveInfo::where('user_id', $userId)->latest()->get();
        return view('user.createForm.leave', compact('leaveInfos'));
    }
    public function store(Request $request, User $user)
    {
        /** @var \App\Models\User $user */ // এই লাইনটি Undefined Method এরর দূর করবে    
        $user = Auth::user();
        $request->validate([
            'user_id' => 'exists:users,id',
            'leaves.*.leave_date' => 'required|date',
            'leaves.*.leave_type' => 'required|string',
            'leaves.*.order_details' => 'required|string|max:255',
            'leaves.*.proof' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        foreach ($request->leaves as $leave) {
            // ১. ফাইল আপলোড হ্যান্ডলিং
            if (isset($leave['proof_file']) && $leave['proof_file'] instanceof \Illuminate\Http\UploadedFile) {
                $leave['proof_file'] = $leave['proof_file']->store('leave_proofs', 'public');
            }

            // ২. updateOrCreate লজিক
            $jobLeaveInfo = $user->leaveInfos()->updateOrCreate(
                ['id' => $request->id ?? null], // যদি রিকোয়েস্টে আইডি থাকে তবে আপডেট, না থাকলে ক্রিয়েট
                [
                    'leave_date'    => $leave['leave_date'],
                    'leave_type'    => $leave['leave_type'],
                    'order_details' => $leave['order_details'],
                    // ফাইল যদি নতুন আপলোড না হয়, তবে অ্যারে থেকে এটি বাদ দেওয়া ভালো যাতে আগেরটা ডিলিট না হয়
                    'proof_file'    => $leave['proof_file'] ?? ($user->leaveInfos()->find($request->id)->proof_file ?? null),
                ]
            );
        }
        if ($jobLeaveInfo->wasRecentlyCreated) {
            $message = 'তথ্য নতুন যোগ করা হয়েছে।';
        } elseif ($jobLeaveInfo->wasChanged()) {
            $message = 'তথ্য সফলভাবে আপডেট করা হয়েছে।';
        } else {
            $message = 'কোনো পরিবর্তন করা হয়নি।';
        }
        return back()->with('success', $message);
    }
    public function destroy($id)
    {
        $leaveInfo = EmployeeLeaveInfo::findOrFail($id);
        $leaveInfo->delete();

        return back()->with('success', 'ছুটির তথ্য সফলভাবে মুছে ফেলা হয়েছে');
    }
}
