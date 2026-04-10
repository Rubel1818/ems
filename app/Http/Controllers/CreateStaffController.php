<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CreateStaffController extends Controller
{
    public function create()
    {
        return view('staff.createStaff');
    }

    public function store(Request $request)
    {
        // ডাটা ভ্যালিডেশন
        $request->validate([
            'name_ban' => 'required|string|regex:/^[\p{Bengali}\s]+$/u|max:255',
            'name_eng' => 'required|string|max:255',
            'mobile'   => 'required|unique:users,mobile|digits:11',
            'email'    => 'required|email|unique:users,email',
            'nid'      => 'required|unique:users,nid|digits_between:10,17',
            'password' => 'required|min:8|confirmed',
        ],[
            'name_ban.required' => 'বাংলা নাম অবশ্যই প্রদান করতে হবে।',
            'name_ban.regex'    => 'বাংলা নাম শুধুমাত্র বাংলা অক্ষর এবং স্পেস থাকতে পারে।',
            'name_eng.required' => 'ইংরেজি নাম অবশ্যই প্রদান করতে হবে।',
            'mobile.required'   => 'মোবাইল নম্বর অবশ্যই প্রদান করতে হবে।',
            'mobile.unique'     => 'এই মোবাইল নম্বরটি ইতিমধ্যে ব্যবহৃত হয়েছে।',
            'mobile.digits'    => 'মোবাইল নম্বরটি ১১ ডিজিটের হতে হবে।',
            'email.required'    => 'ইমেইল ঠিকানা অবশ্যই প্রদান করতে হবে।',
            'email.email'       => 'সঠিক ইমেইল ঠিকানা প্রদান করুন।',
            'email.unique'      => 'এই ইমেইল ঠিকানাটি ইতিমধ্যে ব্যবহৃত হয়েছে।',
            'nid.required'      => 'জাতীয় পরিচয়পত্র নম্বর অবশ্যই প্রদান করতে হবে।',
            'nid.unique'        => 'এই জাতীয় পরিচয়পত্র নম্বরটি ইতিমধ্যে ব্যবহৃত হয়েছে।',
            'nid.numeric'       => 'জাতীয় পরিচয়পত্র নম্বরটি শুধুমাত্র সংখ্যার হতে হবে।',
            'password.required' => 'পাসওয়ার্ড অবশ্যই প্রদান করতে হবে।',
            'password.min'      => 'পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।',
            'password.confirmed'=> 'পাসওয়ার্ড নিশ্চিতকরণ মিলছে না।',
        ]);

        // ইউজার তৈরি
         $user = User::create([
            'name_ban'    => $request->name_ban,
            'name_eng'    => $request->name_eng,
            'mobile'      => $request->mobile,
            'email'       => $request->email,
            'nid'         => $request->nid,
            'email_verified_at' => Carbon::now(),
            'status'      => 'draft', // ডিফল্ট স্ট্যাটাস
            'is_approved' => 0,     // ডিফল্ট অনুমোদিত নয়
            'remember_token' => Str::random(10),
            'password'    => Hash::make($request->password), // পাসওয়ার্ড এনক্রিপশন
        ]);
         DB::table('model_has_roles')->insert([
            'role_id' => 5,
            'model_type' => User::class,
            'model_id' => $user->id,
        ]);


        return redirect()->route('staff.create')->with('status', 'নতুন ইউজার সফলভাবে তৈরি হয়েছে!');
    }
    public function index()
{
    // শুধুমাত্র স্টাফদের লিস্ট নেওয়ার জন্য (যদি রোল ম্যানেজমেন্ট থাকে) 
    // অথবা সাধারণ সব ইউজার দেখতে চাইলে:
    $staffs = User::orderBy('id', 'desc')->paginate(10); 

    return view('staff.showStaff', compact('staffs'));
}
}

