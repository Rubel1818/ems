<?php

namespace App\Http\Controllers;

use App\Models\District;
use Illuminate\Http\Request;
use App\Models\EmployeePresentAddress;

class EmployeePresentAddressController extends Controller
{
    /*
    =============================
    Show Form
    =============================
    */
    public function create()
    {
        $userId = auth()->id(); // Get the authenticated user's ID
        $upazilas = District::with('upazilas')->get()->pluck('upazilas')->flatten();
        // dd($upazilas);
        $districts = District::all();
        $presentAddress = EmployeePresentAddress::where('user_id', $userId)->latest()->get();
        //dd($presentAddress);
        return view('user.createForm.present_address', compact('districts', 'upazilas', 'presentAddress'));
    }

    /*
    =============================
    Store Data
    =============================
    */
    // public function store(Request $request)
    // {
    //     $userId = auth()->id(); // Get the authenticated user's ID   
    //     // Validation
    //     $request->validate([
    //         'address_bn' => 'required|string|max:500',
    //         'address_en' => 'nullable|string|max:500',
    //         'district_id'   => 'required|integer|exists:districts,id',
    //         'upazila_id'    => 'required|integer|exists:upazila,id',
    //     ]);

    //     // Store Data
    //     EmployeePresentAddress::create([
    //         'user_id' => $userId,
    //         'address_bn'  => $request->address_bn,
    //         'address_en'  => $request->address_en,
    //         'district_id'    => $request->district_id,
    //         'upazila_id'     => $request->upazila_id,
    //     ]);

    //     return redirect()->back()->with('success', 'ঠিকানা সংরক্ষণ সফল হয়েছে');
    // }
    public function destroy($id)
    {
        $presentAddress = EmployeePresentAddress::findOrFail($id);
        $presentAddress->delete();

        return redirect()->back()->with('success', 'ঠিকানা সফলভাবে মুছে ফেলা হয়েছে');
    }
    // public function edit() {}

    public function update(Request $request)
    {
        $request->validate([
            // বাংলা অক্ষর, সংখ্যা, স্পেস এবং কমা (,) সাপোর্ট করবে
            'address_bn' => [
                'required',
                'string',
                'max:500',
                // কোলন (:), বিসর্গ (ঃ) এবং স্ল্যাশ (/) যুক্ত করা হয়েছে
                'regex:/^[:ঃ\/।\s\d\x{0980}-\x{09FF},.-]+$/u'
            ],
            'address_en' => 'nullable|string|max:500',
            'district_id'   => 'required|integer|exists:districts,id',
            'upazila_id'    => 'required|integer|exists:upazila,id',
        ], [
            'address_bn.regex' => 'ঠিকানা অবশ্যই বাংলায় লিখতে হবে।',
        ]);

        try {
            $userId = auth()->id();

            // ২. চেক করা: ইউজারের এমন কোনো রেকর্ড আছে কি যা ইতিমধ্যে অনুমোদিত (status == 0)?
            $existingApprovedRecord = EmployeePresentAddress::where('user_id', $userId)
                ->where('status', 1)
                ->first();

            // ৩. লজিক: যদি অনুমোদিত রেকর্ড থাকে এবং এটি নতুন এন্ট্রি করার চেষ্টা হয়
            if ($existingApprovedRecord && !$request->address_id) {
                return redirect()->back()->with('error', 'আপনার বর্তমান ঠিকানা অনুমোদনের অপেক্ষায় রয়েছে, অনুমোদন না হওয়া পর্যন্ত নতুন তথ্য যুক্ত করতে পরবেন না। আপনি আগের তথ্য আপডেট করতে পারেন।');
            }

            // ৪. আপডেট অথবা ক্রিয়েট লজিক
            EmployeePresentAddress::updateOrCreate(
                ['id' => $request->address_id], // এই আইডির ভিত্তিতে খুঁজবে
                [
                    'address_bn'  => $request->address_bn,
                    'address_en'  => $request->address_en,
                    'district_id' => $request->district_id,
                    'upazila_id'  => $request->upazila_id,
                    'user_id'     => $userId,
                ]
            );

            $message = $request->address_id ? 'তথ্য সফলভাবে আপডেট হয়েছে।' : 'তথ্য সফলভাবে সংরক্ষিত হয়েছে।';

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'কিছু একটা ভুল হয়েছে: ' . $e->getMessage());
        }
    }
}
