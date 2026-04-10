<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // ১. ভ্যালিডেশন এবং ইউনিক চেক (এটি ডাটাবেজ এরর আটকাবে)
        $request->validate([
            'name_eng' => ['required', 'string', 'max:255'],
            'name_ban' => ['required', 'string', 'max:255'],
            'mobile'   => ['required', 'string', 'max:15', 'unique:users,mobile'], // মোবাইল ইউনিক করা হলো
            'nid'      => ['required', 'digits:10', 'unique:users,nid'],         // NID ইউনিক করা হলো
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ], [
            // ২. কাস্টম বাংলা মেসেজ (ইউজারকে দেখানোর জন্য)
            'mobile.unique' => 'এই মোবাইল নম্বরটি ইতিমধ্যে নিবন্ধিত হয়েছে।',
            'nid.unique'    => 'এই এনআইডি নম্বরটি ইতিমধ্যে ব্যবহৃত হয়েছে।',
            'email.unique'  => 'এই ইমেইলটি ইতিমধ্যে আমাদের সিস্টেমে আছে।',
            'nid.digits'    => 'এনআইডি নম্বরটি অবশ্যই ১০ ডিজিটের হতে হবে।',
        ]);

        try {
            // ৩. ইউজার তৈরি করা
            $user = User::create([
                'name_eng' => $request->name_eng,
                'name_ban' => $request->name_ban,
                'mobile'   => $request->mobile,
                'nid'      => $request->nid,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // ৪. রোল অ্যাসাইন এবং ইভেন্ট ফায়ার
            $user->assignRole('UserDashboard');
            event(new Registered($user));

            // ৫. লগইন করিয়ে ড্যাশবোর্ডে পাঠানো
            Auth::login($user);

            return redirect(route('dashboardView', absolute: false));
        } catch (\Exception $e) {
            // অপ্রত্যাশিত কোনো টেকনিক্যাল এরর হলে সাদা স্ক্রিন না দেখিয়ে মেসেজ দেখানো
            return redirect()->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'দুঃখিত, কোনো একটি সমস্যা হয়েছে। আবার চেষ্টা করুন।');
        }
    }
}
