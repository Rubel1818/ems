<?php

namespace App\Http\Controllers\Employee\job;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeChildDetail;
use db;


class ChildrenInfoController extends Controller
{
    public function create()
    {
        $children = auth()->user()->children()->latest()->get();
        return view('user.createForm.children_info', compact('children'));
        //return view('user.createForm.children_info');
    }
    public function store(Request $request)
    {
        // ১. ভ্যালিডেশন (Array Validation)
        $request->validate([
            'child' => 'required|array|min:1',
            'child.*.name_bn' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\x{0980}-\x{09FF}\s.]+$/u' // শুধুমাত্র বাংলা অক্ষর, স্পেস এবং ডট (.) সাপোর্ট করবে
            ],
            'child.*.name_en' => 'required|string|max:255',
            'child.*.dob'     => 'required|date',
            'child.*.nid_birth_reg' => [
                'required',
                'numeric',
                'digits_between:10,15',
                'distinct', // এটি নিশ্চিত করবে যে ফর্মে একই নম্বর দুইবার লেখা হয়নি
                'unique:employee_children_details,nid_birth_reg' // এটি ডাটাবেজে আগে থেকে আছে কি না চেক করবে
            ],
            'child.*.remarks' => 'nullable|string|max:500',
        ], [
            // কাস্টম এরর মেসেজ (ঐচ্ছিক)
            'child.*.name_bn.regex' => 'সন্তানের বাংলা নাম অবশ্যই দিতে হবে।',
            'child.*.name_bn.required' => 'সন্তানের বাংলা নাম অবশ্যই দিতে হবে।',
            'child.*.dob.required'     => 'জন্ম তারিখ দিতে হবে।',
            'child.*.nid_birth_reg.required'     => 'জন্ম নিবন্ধন  দিতে হবে।',
            'child.*.nid_birth_reg.digits_between' => 'নম্বরটি অবশ্যই ১০ থেকে ১৫ ডিজিটের মধ্যে হতে হবে।',
            'child.*.nid_birth_reg.digits_between' => 'নম্বরটি অবশ্যই ১০ থেকে ১৫ ডিজিটের মধ্যে হতে হবে।',
            'child.*.nid_birth_reg.distinct'       => 'আপনি একই এনআইডি/জন্ম নিবন্ধন নম্বর একাধিকবার ব্যবহার করেছেন।',
            'child.*.nid_birth_reg.unique'         => 'এই এনআইডি/জন্ম নিবন্ধন নম্বরটি ইতিমধ্যে আমাদের ডাটাবেজে নিবন্ধিত আছে।',
        ]);

        $user = auth()->user();

        try {
            // ২. ট্রানজ্যাকশন শুরু (যাতে ডাটা সেভ হওয়ার সময় কোনো ভুল হলে সব রোলব্যাক হয়)
            \DB::beginTransaction();

            // ৩. পুরনো ডাটা সিঙ্ক (Sync Logic)
            // নতুন ডাটা সেভ করার আগে আগের সন্তানদের তথ্য মুছে ফেলা হচ্ছে যাতে ডুপ্লিকেট না হয়।
            //   $user->children()->delete();

            // ৪. লুপ চালিয়ে নতুন ডাটা ইনসার্ট
            foreach ($request->child as $childData) {
                // যদি অন্তত বাংলা নাম থাকে, তবেই সেভ করবে
                if (!empty($childData['name_bn'])) {
                    $user->children()->updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'dob' => $childData['dob'], // ইউনিক ফিল্ড হিসেবে জন্ম তারিখ ব্যবহার করা হচ্ছে
                        ],
                        [
                            'name_bn'        => $childData['name_bn'],
                            'name_en'        => $childData['name_en'],
                            'dob'            => $childData['dob'],
                            'nid_birth_reg'  => $childData['nid_birth_reg'],
                            'remarks'        => $childData['remarks'],
                        ]
                    );
                }
            }

            \DB::commit();
            return redirect()->back()->with('success', 'সন্তানদের সকল তথ্য সফলভাবে সংরক্ষিত হয়েছে।');
        } catch (\Exception $e) {
            \DB::rollBack();
            // এরর হলে লগ চেক করার জন্য $e->getMessage() ব্যবহার করতে পারেন
            return redirect()->back()->with('error', 'দুঃখিত! তথ্য সংরক্ষণে সমস্যা হয়েছে।');
        }
    }
    public function destroy($id)
    {
        try {
            $child = auth()->user()->children()->findOrFail($id);
            $child->delete();
            return redirect()->back()->with('success', 'তথ্যটি সফলভাবে মুছে ফেলা হয়েছে।');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'মুছে ফেলার সময় সমস্যা হয়েছে।');
        }
    }
}
