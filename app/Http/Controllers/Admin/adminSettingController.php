<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;

class adminSettingController extends Controller
{
    public function settings()
    {
        // ডাটাবেজ থেকে প্রথম রেকর্ডটি নিয়ে আসা
        $siteSettings = \App\Models\SiteSetting::first();
        return view('admin.settings', compact('siteSettings'));
    }

    // public function updateSettings(Request $request)
    // {
    //     // ভ্যালিডেশন
    //     $request->validate([
    //         'submission_start' => 'required|date',
    //         'submission_end' => 'required|date|after:submission_start',
    //     ]);

    //     // ডাটা আপডেট বা ক্রিয়েট করা
    //     $setting = \App\Models\SiteSetting::first() ?? new \App\Models\SiteSetting;
    //     $setting->submission_start = $request->submission_start;
    //     $setting->submission_end = $request->submission_end;
    //     $setting->save();

    //     return back()->with('success', 'আবেদনের সময়সীমা সফলভাবে আপডেট করা হয়েছে।');
    // }

    public function updateSettings(Request $request)
    {
        // ১. ভ্যালিডেশন
        $request->validate([
            'submission_start' => 'required|date',
            'submission_end' => 'required|date|after:submission_start',
        ]);

        // ২. ডাটা আপডেট বা ক্রিয়েট করা
        $setting = \App\Models\SiteSetting::first() ?? new \App\Models\SiteSetting;
        $setting->submission_start = $request->submission_start;
        $setting->submission_end = $request->submission_end;
        $setting->save();

        // ৩. 'stuff' রোলধারী ইউজারদের স্ট্যাটাস 'draft' করা
        // এটি Spatie Role প্যাকেট ব্যবহার করলে নিচের মতো হবে:
        \App\Models\User::role('stuff')->update(['status' => 'draft']);

        /* বিকল্প পদ্ধতি (যদি Spatie ব্যবহার না করেন এবং রোল কলাম ইউজার টেবিলেই থাকে):
       \App\Models\User::where('role', 'stuff')->update(['status' => 'draft']);
    */

        return back()->with('success', 'আবেদনের সময়সীমা সফলভাবে আপডেট করা হয়েছে এবং সকল স্টাফ প্রোফাইল ড্রাফট করা হয়েছে।');
    }
}
