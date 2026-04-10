<?php

namespace App\Http\Controllers\Employee\Job;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\EmployeeJobInfo; // make sure this model exists
use App\Models\StuffDesignation;
use App\Models\section;

class BasicJobInfoController extends Controller
{
    public function create()
    {
        $designations = \App\Models\StuffDesignation::all();
        $sections = \App\Models\Section::with('children.children')->whereNull('parent_id')->get();
        $payScales = \App\Models\PayScale::all();

        // Fetch the specific user's job info for the list view
        $jobInfos = \App\Models\EmployeeJobInfo::with(['currentStuffDesignation', 'currentSection'])
            ->where('user_id', auth()->id())
            ->get();

        return view('user.createForm.jobInfo_form', compact('designations', 'sections', 'payScales', 'jobInfos'));
    }

    // public function store(Request $request)
    // {
    //     $user = Auth::user();
    //     //dd($user);
    //     // ডাটা অলরেডি আছে কি না চেক করা
    //     // $exists = EmployeeJobInfo::where('user_id', auth()->id())->exists();

    //     // if ($exists) {
    //     //     return redirect()->back()->with('error', 'আপনার তথ্য ইতিমধ্যে সংরক্ষিত আছে। আপনি নতুন করে আর তথ্য যোগ করতে পারবেন না।');
    //     // }


    //     $validated = $request->validate([
    //         'joining_date'              => 'required|date',
    //         // First (initial) job info
    //         'fr_stuff_designation_id'   => 'required|integer|exists:stuff_designations,id',
    //         'fr_payscale_id'            => 'required|integer|exists:pay_scales,id',

    //         // Current job info
    //         'cr_payscale_id'            => 'required|integer|exists:pay_scales,id',
    //         'cr_stuff_designation_id'   => 'required|integer|exists:stuff_designations,id',
    //         'current_post_joining_date' => 'nullable|date',
    //         'current_office_posting_date' => 'nullable|date',
    //         'cr_sections_id'            => 'required|integer|exists:sections,id',

    //         // 'current_office_name'       => 'nullable|string|max:255',
    //         // Service related
    //         'permanent_date'            => 'nullable|date',
    //         'gpf_account_number'        => 'nullable|string|max:255',
    //         'gpf_type'                  => 'nullable|string|in:ইনক্রিমেন্টসহ,ইনক্রিমেন্ট ব্যতীত',

    //         // File upload
    //         'service_book_file'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    //     ]);

    //     //  dd($validated);
    //     // ফাইল হ্যান্ডলিং (Service Book)
    //     if ($request->hasFile('service_book_file')) {
    //         $validated['service_book_file'] = $request->file('service_book_file')->store('service_books', 'public');
    //     }

    //     // ৪. সেভ বা আপডেট
    //     $jobInfos = \App\Models\EmployeeJobInfo::updateOrCreate(
    //         ['user_id' => $user->id],
    //         $validated
    //     );
    //     if ($jobInfos->wasRecentlyCreated) {
    //         $message = 'তথ্য নতুন যোগ করা হয়েছে।';
    //     } elseif ($jobInfos->wasChanged()) {
    //         $message = 'তথ্য সফলভাবে আপডেট করা হয়েছে।';
    //     } else {
    //         $message = 'কোনো পরিবর্তন করা হয়নি।';
    //     }
    //     return back()->with('success', $message);
    // }
    public function store(Request $request)
    {
        $user = Auth::user();

        // ১. বিদ্যমান ডাটা এবং তার স্ট্যাটাস চেক করা
        $jobInfo = \App\Models\EmployeeJobInfo::where('user_id', $user->id)->first();
        $isApproved = ($jobInfo && $jobInfo->status == 0);

        // ২. ডাইনামিক ভ্যালিডেশন রুলস
        $rules = [
            // বর্তমান পদের তথ্য (এগুলো সবসময় আপডেট করা যাবে)
            'cr_payscale_id'            => 'required|integer|exists:pay_scales,id',
            'cr_stuff_designation_id'   => 'required|integer|exists:stuff_designations,id',
            'current_post_joining_date' => 'nullable|date',
            'cr_sections_id'            => 'required|integer|exists:sections,id',
        ];

        // যদি স্ট্যাটাস ০ না হয় (অর্থাৎ এখনো অনুমোদিত হয়নি বা নতুন ডাটা), তবে বাকি ফিল্ডগুলো ভ্যালিডেট করবে
        if (!$isApproved) {
            $rules = array_merge($rules, [
                'joining_date'                => 'required|date',
                'fr_stuff_designation_id'     => 'required|integer|exists:stuff_designations,id',
                'fr_payscale_id'              => 'required|integer|exists:pay_scales,id',
                'current_office_posting_date' => 'nullable|date',
                'permanent_date'              => 'nullable|date',
                'gpf_account_number'          => 'nullable|string|max:255',
                'gpf_type'                    => 'nullable|string|in:ইনক্রিমেন্টসহ,ইনক্রিমেন্ট ব্যতীত',
                'service_book_file'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
        }

        // ৩. কাস্টম এরর মেসেজ (বাংলায়)
        $messages = [
            'required'                  => ':attribute অবশ্যই প্রদান করতে হবে।',
            'date'                      => ':attribute সঠিক তারিখ ফরম্যাটে হতে হবে।',
            'exists'                    => 'নির্বাচিত :attribute সঠিক নয়।',
            'integer'                   => 'এটি অবশ্যই একটি সংখ্যা হতে হবে।',
            'mimes'                     => 'ফাইলটি অবশ্যই pdf, jpg, jpeg অথবা png ফরম্যাটে হতে হবে।',
            'max'                       => 'ফাইল সাইজ ৫ মেগাবাইটের বেশি হতে পারবে না।',
            'gpf_type.in'               => 'ভবিষ্য তহবিলের প্রকৃতি অবশ্যই ইনক্রিমেন্টসহ অথবা ইনক্রিমেন্ট ব্যতীত হতে হবে।',
        ];

        // ফিল্ডের নামগুলো বাংলায় দেখানোর জন্য এট্রিবিউট নাম সেট করা
        $attributes = [
            'joining_date'                => 'চাকরিতে যোগদানের তারিখ',
            'fr_stuff_designation_id'     => 'প্রথম যোগদানের পদ',
            'fr_payscale_id'              => 'প্রথম পদের গ্রেড',
            'cr_payscale_id'              => 'বর্তমান বেতন গ্রেড',
            'cr_stuff_designation_id'   => 'বর্তমান পদের নাম',
            'current_post_joining_date'   => 'বর্তমান পদে যোগদানের তারিখ',
            'cr_sections_id'              => 'শাখা/সেলের নাম',
            'gpf_type'                    => 'ভবিষ্য তহবিলের প্রকৃতি',
        ];

        $validated = $request->validate($rules, $messages, $attributes);

        // ৪. ফাইল হ্যান্ডলিং (শুধুমাত্র যদি স্ট্যাটাস ০ না হয় বা নতুন ফাইল আপলোড হয়)
        if (!$isApproved && $request->hasFile('service_book_file')) {
            $validated['service_book_file'] = $request->file('service_book_file')->store('service_books', 'public');
        }

        // ৫. ডাটা সেভ বা আপডেট লজিক
        if ($isApproved) {
            // স্ট্যাটাস ০ হলে শুধুমাত্র বর্তমান পদের তথ্য আপডেট হবে
            $jobInfo->update([
                'cr_payscale_id'            => $request->cr_payscale_id,
                'cr_stuff_designation_id'   => $request->cr_stuff_designation_id,
                'current_post_joining_date' => $request->current_post_joining_date,
                'cr_sections_id'            => $request->cr_sections_id,
            ]);
            $message = 'অনুমোদিত তথ্যের বর্তমান পদের বিবরণ সফলভাবে আপডেট করা হয়েছে।';
        } else {
            // নতুন ডাটা বা স্ট্যাটাস ০ না থাকলে সব ডাটা আপডেট হবে
            $jobInfo = \App\Models\EmployeeJobInfo::updateOrCreate(
                ['user_id' => $user->id],
                $validated
            );

            if ($jobInfo->wasRecentlyCreated) {
                $message = 'তথ্য সফলভাবে সংরক্ষিত হয়েছে।';
            } else {
                $message = 'তথ্য সফলভাবে আপডেট করা হয়েছে।';
            }
        }

        return back()->with('success', $message);
    }

    // Add the Destroy method
    public function destroy($id)
    {
        $info = \App\Models\EmployeeJobInfo::where('user_id', auth()->id())->findOrFail($id);
        $info->delete();
        return back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
