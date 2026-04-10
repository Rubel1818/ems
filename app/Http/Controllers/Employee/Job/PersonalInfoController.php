<?php

namespace App\Http\Controllers\Employee\Job;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeePersonalDetail;
use Illuminate\Support\Facades\Auth;
use App\Models\District;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Model\EmployeeJobInfo;

class PersonalInfoController extends Controller
{
    public function create()
    {
        // শুধুমাত্র লগইন করা ইউজারের পার্সোনাল ডিটেইলস নিয়ে আসা
        $employee = Auth::user()->personalDetails;
        $upazilas = District::with('upazilas')->get()->pluck('upazilas')->flatten();
        $districts = district::get();
        return view('user.createForm.personal_info', compact('employee', 'districts', 'upazilas'));
    }
    public function store(Request $request)
    {
        $user = Auth::user();

        // Retrieve existing details if they exist to handle unique validation
        $employee = $user->personalDetails;

        // ১. ডাটা ভ্যালিডেশন এবং কাস্টম মেসেজ
        $validatedData = $request->validate([
            'father_name_bn'        => 'required|string|max:255|regex:/^[\x{0980}-\x{09FF}\s]+$/u',
            'father_name_en'        => 'required|string|max:255',
            'mother_name_bn'        => 'required|string|max:255|regex:/^[\x{0980}-\x{09FF}\s]+$/u',
            'mother_name_en'        => 'required|string|max:255',
            'birth_date'            => 'required|date',
            'nid'                   => 'required|string|digits_between:10,17|unique:employee_personal_details,nid,' . ($employee->id ?? 'NULL'),
            'photo'                 => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'permanent_address_bn'  => 'required|string',
            'permanent_address_en'  => 'required|string',
            'permanent_district_id' => 'required|exists:districts,id',
            'upazila_id'            => 'required|exists:upazila,id', // নিশ্চিত হয়ে নিন টেবিল নাম upazilas কি না
            'gender'                => 'required',
            'blood_group'           => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'religion'              => 'nullable|string|max:50',
            'email'                 => 'required|email|unique:employee_personal_details,email,' . ($employee->id ?? 'NULL'),
            'alternate_mobile'      => 'nullable|numeric|digits:11',
            'etin_number'           => 'nullable|numeric|digits_between:10,15',
        ], [
            // কাস্টম এরর মেসেজ (বাংলায়)
            'father_name_bn.required'       => 'পিতার নাম (বাংলা) অবশ্যই প্রদান করতে হবে।',
            'father_name_bn.regex'    => 'পিতার নাম অবশ্যই বাংলায় হতে হবে।',
            'mother_name_bn.regex'    => 'মাতার নাম অবশ্যই বাংলায় হতে হবে।',
            'father_name_en.required'       => 'পিতার নাম (ইংরেজি) অবশ্যই প্রদান করতে হবে।',
            'mother_name_bn.required'       => 'মাতার নাম (বাংলা) অবশ্যই প্রদান করতে হবে।',
            'mother_name_en.required'       => 'মাতার নাম (ইংরেজি) অবশ্যই প্রদান করতে হবে।',
            'birth_date.required'           => 'জন্ম তারিখ প্রদান করা আবশ্যক।',
            'birth_date.date'               => 'সঠিক জন্ম তারিখ প্রদান করুন।',
            'nid.required'                  => 'জাতীয় পরিচয়পত্র (NID) নম্বর প্রদান করুন।',
            'nid.unique'                    => 'এই NID নম্বরটি ইতিমধ্যে সিস্টেমে নিবন্ধিত আছে।',
            'nid.digits_between'           => 'NID নম্বরটি ১০ থেকে ১৭ ডিজিটের মধ্যে হতে হবে।',
            'photo.image'                   => 'ফাইলটি অবশ্যই একটি ছবি হতে হবে।',
            'photo.mimes'                   => 'ছবিটি অবশ্যই jpeg, png অথবা jpg ফরম্যাটে হতে হবে।',
            'photo.max'                     => 'ছবির আকার ২ মেগাবাইটের (2MB) বেশি হতে পারবে না।',
            'permanent_address_bn.required' => 'স্থায়ী ঠিকানা (বাংলা) লিখুন।',
            'permanent_address_en.required' => 'স্থায়ী ঠিকানা (ইংরেজি) লিখুন।',
            'permanent_district_id.required' => 'স্থায়ী জেলা নির্বাচন করুন।',
            'permanent_district_id.exists'  => 'নির্বাচিত জেলাটি সঠিক নয়।',
            'upazila_id.required'           => 'উপজেলা নির্বাচন করুন।',
            'upazila_id.exists'             => 'নির্বাচিত উপজেলাটি সঠিক নয়।',
            'gender.required'               => 'লিঙ্গ (Gender) নির্বাচন করুন।',
            'blood_group.in'                => 'সঠিক রক্তে গ্রুপ নির্বাচন করুন।',
            'email.required'                => 'ইমেইল ঠিকানা অবশ্যই প্রদান করতে হবে।',
            'email.email'                   => 'সঠিক ইমেইল ফরম্যাট ব্যবহার করুন (উদা: name@example.com)।',
            'email.unique'                  => 'এই ইমেইলটি ইতিমধ্যে অন্য একজন ব্যবহার করছেন।',
            'alternate_mobile.digits'       => 'বিকল্প মোবাইল নম্বরটি অবশ্যই ১১ ডিজিটের হতে হবে।',
            'alternate_mobile.numeric'      => 'মোবাইল নম্বরে শুধুমাত্র সংখ্যা ব্যবহার করুন।',
            'etin_number.digits_between'    => 'ই-টিন (e-TIN) নম্বরটি ১০ থেকে ১৫ ডিজিটের মধ্যে হতে হবে।',
            'etin_number.numeric'           => 'ই-টিন নম্বর শুধুমাত্র সংখ্যা হতে হবে।',
        ]);

        // 2. Photo Handling
        if ($request->hasFile('photo')) {
            // Delete old photo if it exists
            if ($employee && $employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }

            // Store new photo
            $path = $request->file('photo')->store('photos', 'public');
            $validatedData['photo'] = $path;
        }

        // 3. Create or Update (Upsert)
        // We search by user_id and update the validated data
        // $personalInfo = \App\Models\EmployeePersonalDetail::updateOrCreate(
        //     ['user_id' => $user->id],
        //     $validatedData
        // );
        // ১. প্রথমে ইউজার আইডি দিয়ে বিদ্যমান রেকর্ডটি খুঁজে বের করুন
        $personalInfo = \App\Models\EmployeePersonalDetail::where('user_id', $user->id)->first();
        // dd($personalInfo);

        if ($personalInfo) {
            // ২. যদি রেকর্ড থাকে এবং স্ট্যাটাস ০ হয়, তবে আপডেট হবে না
            if ($personalInfo->status == 0) {
                return back()->with('error', 'আপনার তথ্য অনুমোদিত (Status 0), তাই এটি এখন আপডেট করা সম্ভব নয়।');
            }

            // ৩. স্ট্যাটাস ০ না হলে আপডেট করুন
            $personalInfo->update($validatedData);
        } else {
            // ৪. যদি আগে কোনো রেকর্ড না থাকে, তবে নতুন তৈরি করুন
            $personalInfo = \App\Models\EmployeePersonalDetail::create(
                array_merge(['user_id' => $user->id], $validatedData)
            );
        }

        // 4. Determine Message
        if ($personalInfo->wasRecentlyCreated) {
            $message = 'তথ্য নতুন যোগ করা হয়েছে।';
        } elseif ($personalInfo->wasChanged()) {
            $message = 'তথ্য সফলভাবে আপডেট করা হয়েছে।';
        } else {
            $message = 'কোনো পরিবর্তন করা হয়নি।';
        }

        return back()->with('success', $message);
    }
    public function destroy($id)
    {
        $info = EmployeePersonalDetail::findOrFail($id);
        if ($info->photo) {
            Storage::disk('public')->delete($info->photo);
        }
        $info->delete();
        return back()->with('success', 'তথ্য মুছে ফেলা হয়েছে।');
    }
}
