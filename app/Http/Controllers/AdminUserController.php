<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
//use EmailVerificationNotificationController;
// User Management এর জন্য AdminController মেথড ব্যবহার করা হয়েছে  
class AdminUserController extends Controller
{
    // User Management এর জন্য AdminController মেথড
    public function userIndex(Request $request)
    {
        // ১. কোয়েরি শুরু করা (শুধুমাত্র ভেরিফাইড ইউজারদের জন্য)
        $query = User::whereNotNull('email_verified_at')
            ->where('email', '!=', 'abadulhaque600@gmail.com');

        // ২. সার্চ লজিক: নাম বা ইমেইল দিয়ে ফিল্টার
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // ৩. স্ট্যাটাস ফিল্টার (অনুমোদিত/অপেক্ষমান)
        if ($request->filled('status')) {
            $query->where('is_approved', $request->input('status'));
        }

        // ৪. ডাটা ফেচ করা
        $users = $query->with('roles', 'personalDetails') // সাথে প্রোফাইল পিকচারের জন্য রিলেশন লোড করা
            ->latest()
            ->paginate(5) // 3 জন
            ->withQueryString(); // এটি সার্চ রেজাল্টকে পেজিনেশনের লিঙ্কে ধরে রাখবে

        // Spatie Roles ফেচ করা
        $roles = \Spatie\Permission\Models\Role::all();

        return view('admin.user_management', compact('users', 'roles'));
    }

    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_approved' => true]);
        return back()->with('success', 'ইউজার এপ্রুভ করা হয়েছে।');
    }

    public function changeRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->syncRoles($request->role);
        return back()->with('success', 'ইউজারের রোল পরিবর্তন করা হয়েছে।');
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('success', 'ইউজার সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
