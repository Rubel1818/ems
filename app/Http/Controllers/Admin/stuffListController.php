<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\EmployeeJobInfo;
use App\Models\StuffDesignation;
use App\Models\role;


class stuffListController extends Controller
{
    public function index()
    {

        // যে রোলগুলোকে আমরা তালিকায় দেখাবো না
        $excludedRoles = ['admin', 'employee', 'UserDashboard', 'Ictadmin'];

        $query = User::with(['jobInfo.currentStuffDesignation'])
            ->whereDoesntHave('roles', function ($query) use ($excludedRoles) {
                $query->whereIn('name', $excludedRoles);
            })
            // ->where('status', 'addFile')
            ->where('is_approved', true); // অনুমোদিত কর্মচারীদের দেখাবে
        // ->get();

        $user = auth()->user();
        if ($user->hasRole('Ictadmin')) {
            $query->where('status', 'addFile'); // সুপার এডমিন দেখবে addFile স্ট্যাটাস
        } elseif ($user->hasRole('admin')) {
            $query->where('status', 'checked'); // ম্যানেজার দেখবে processing স্ট্যাটাস
        } elseif ($user->hasRole('employee')) {
            $query->where('status', 'submitted'); // স্টাফ দেখবে completed স্ট্যাটাস
        } else {
            // ডিফল্ট হিসেবে আপনার আগের স্ট্যাটাসটি রাখতে পারেন
            $query->where('status', 'draft'); // অথবা অন্য কোনো স্ট্যাটাস যা আপনি ডিফল্ট রাখতে চান
        }

        // ৩. ডাটা ফেচ করা
        $stuffList = $query->get();
        return view('admin.stuff_list', compact('stuffList'));
    }
    public function final()
    {
        // যে রোলগুলোকে আমরা তালিকায় দেখাবো না
        $excludedRoles = ['admin', 'employee', 'UserDashboard'];

        $stuffList = User::with(['jobInfo.currentStuffDesignation'])
            ->whereDoesntHave('roles', function ($query) use ($excludedRoles) {
                $query->whereIn('name', $excludedRoles);
            })
            ->where('status', 'approved')
            ->where('is_approved', true) // অনুমোদিত কর্মচারীদের দেখাবে
            ->get();
        return view('admin.stuff_list_final', compact('stuffList'));
    }
}
