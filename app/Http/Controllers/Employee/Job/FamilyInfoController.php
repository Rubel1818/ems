<?php

namespace App\Http\Controllers\Employee\Job;

use App\Http\Controllers\Controller;
use App\Models\EmployeeFamilyInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class FamilyInfoController extends Controller
{
    public function create()
    {
        // বর্তমানে লগইন করা ইউজার এর সকল ডাটা গেট করা
        $familyInfos = EmployeeFamilyInfo::where('user_id', Auth::id())->latest()->get();
        return view('user.createForm.family_info', compact('familyInfos'));
        //return view('user.createForm.family_info');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'maritalStatus' => 'required|string',

            // maritalStatus যদি 'married' হয় তবে spouse_name_bn লাগবেই
            'spouse_name_bn' => [
                'required_if:maritalStatus,married',
                'nullable',
                'string',
                'max:500',
                'regex:/^[।\s\d\x{0980}-\x{09FF},.-]+$/u'
            ],

            'spouse_name_en' => 'required_if:maritalStatus,married|nullable|string|max:255',

            'spouse_dob' => 'required_if:maritalStatus,married|nullable|date',

            'marriage_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'spouse_nid_birth_reg' => 'required_if:maritalStatus,married|nullable|string|digits_between:10,17',

        ], [
            // কাস্টম মেসেজ
            'spouse_name_bn.required_if' => 'বিবাহিত হলে স্বামী/স্ত্রীর নাম (বাংলায়) অবশ্যই প্রদান করতে হবে।',
            'spouse_name_bn.regex' => 'স্বামী/স্ত্রীর নাম অবশ্যই বাংলায় লিখতে হবে।',

            'spouse_name_en.required_if' => 'স্বামী/স্ত্রীর নাম (ইংরেজিতে) অবশ্যই প্রদান করতে হবে।',

            'spouse_dob.required_if' => 'স্বামী/স্ত্রীর জন্ম তারিখ অবশ্যই প্রদান করতে হবে।',

            'spouse_nid_birth_reg.required_if' => 'স্বামী/স্ত্রীর এনআইডি অথবা জন্ম নিবন্ধন নম্বর অবশ্যই প্রদান করতে হবে।',
            'spouse_nid_birth_reg.digits_between' => 'এনআইডি/জন্ম নিবন্ধন নম্বর ১০ থেকে ১৭ ডিজিটের মধ্যে হতে হবে।',
        ]);

        // ✅ File Upload
        if ($request->hasFile('marriage_certificate')) {
            $file = $request->file('marriage_certificate');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('marriage_certificates', $filename, 'public');

            $validated['marriage_certificate'] = $path;
        }

        // ✅ Employee ID (Login User)
        $validated['user_id'] = Auth::id(); // যদি user = employee হয়

        // ✅ Save
        EmployeeFamilyInfo::updateOrCreate(['user_id' => Auth::id()], $validated);

        return redirect()->back()->with('success', 'Family Info Saved Successfully');
    }
    public function destroy($id)
    {
        $info = EmployeeFamilyInfo::where('user_id', Auth::id())->findOrFail($id);
        $info->delete();
        return redirect()->back()->with('success', 'তথ্য মুছে ফেলা হয়েছে!');
    }
}
