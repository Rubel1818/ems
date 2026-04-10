<?php

namespace App\Http\Controllers\Employee\job;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StaffDisciplinaryAction as DisciplinaryAction;
use Illuminate\Support\Facades\Log; // যদি লগিং দরকার হয়

class DisciplinaryActionController extends Controller
{
    public function store(Request $request)
    {
        // ১. has_case ভ্যালিডেট করুন
        $request->validate([
            'has_case' => 'required|in:yes,no',
        ]);

        $casePath = null;

        if ($request->has_case === 'yes') {
            // ২. যদি 'yes' হয়, তাহলে ফিল্ডগুলো ভ্যালিডেট করুন
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'judgment_date' => 'required|date',
                'punishment_type' => 'required|string',
                'case_subject' => 'required|string',
                'punishment_details' => 'required|string',
                'case_file' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            // ৩. ফাইল হ্যান্ডলিং
            if ($request->hasFile('case_file')) {
                $file = $request->file('case_file');
                $fileName = 'case_' . $request->user_id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $casePath = $file->storeAs('case_files', $fileName, 'public');
            }
        } else {
            // যদি 'no' হয়, শুধু user_id ভ্যালিডেট করুন
            $request->validate([
                'user_id' => 'required|exists:users,id',
            ]);
        }

        try {
            // ৪. রেকর্ড তৈরি (has_case যোগ করুন যদি মডেলে থাকে)
            DisciplinaryAction::create([
                'user_id'            => $request->user_id,
                'has_case'           => $request->has_case, // যদি মডেলে এই ফিল্ড থাকে
                'judgment_date'      => $request->has_case === 'yes' ? $request->judgment_date : null,
                'punishment_type'    => $request->has_case === 'yes' ? $request->punishment_type : null,
                'case_subject'       => $request->has_case === 'yes' ? $request->case_subject : null,
                'punishment_details' => $request->has_case === 'yes' ? $request->punishment_details : null,
                'case_file'          => $casePath,
            ]);

            return back()->with('success', 'মামলার তথ্য সফলভাবে সংরক্ষিত হয়েছে।');
        } catch (\Exception $e) {
            // dd() রিমুভ করুন এবং লগ করুন
            Log::error('Disciplinary Action Store Error: ' . $e->getMessage());
            return back()->with('error', 'তথ্য সংরক্ষণে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।');
        }
    }
}
