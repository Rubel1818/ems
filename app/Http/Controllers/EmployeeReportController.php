<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\District;
use App\Models\Upazila;
use Illuminate\Support\Facades\DB;

class EmployeeReportController extends Controller
{
    /*
    =========================
    Show Report Page
    =========================
    */
    public function index()
    {
        // ড্রপডাউনের জন্য প্রয়োজনীয় ডাটা
        $districts = District::orderBy('district_name_bn', 'asc')->get();
        $designations = DB::table('stuff_designations')->select('designation_name_bn')->distinct()->get();

        return view('report.index', compact('districts', 'designations'));
    }

    /*
    =========================
    Search / Filter Data
    =========================
    */
    public function search(Request $request)
    {

        $inputs = $request->except(['page', '_token']);
        $hasFilter = false;

        foreach ($inputs as $key => $value) {
            if ($request->filled($key)) {
                $hasFilter = true;
                break;
            }
        }

        // যদি কোনো ফিল্টার না থাকে, তবে খালি রেজাল্ট পাঠান
        if (!$hasFilter) {
            $users = User::where('id', 0)->paginate(15); // কোনো ডাটা মিলবে না এমন কুয়েরি
            $districts = District::orderBy('district_name_bn', 'asc')->get();
            $designations = DB::table('stuff_designations')->select('designation_name_bn')->distinct()->get();

            return view('report.index', compact('users', 'districts', 'designations'))
                ->with('error', 'অনুগ্রহ করে অন্তত একটি ফিল্টার সিলেক্ট করুন।');
        }
        $query = User::query();

        // ইগার লোডিং (N+1 সমস্যা সমাধানের জন্য)
        $query->with([
            'personalDetails',
            'presentAddress',
            'presentAddress',
            'jobPositions',
            'personalDetails',
            'payscale',
            'jobInfo'
        ]);

        /*
        =========================
        FILTERS
        =========================
        */

        // 🔹 পদের নাম
        if ($request->filled('post_name')) {
            $query->whereHas('jobInfo.currentStuffDesignation', function ($q) use ($request) {
                $q->where('designation_name_bn', $request->post_name);
            });
        }

        // 🔹 গ্রেড
        if ($request->filled('grade')) {
            $query->whereHas('payscale.currentPayScale', function ($q) use ($request) {
                $q->where('grade', $request->grade); // অথবা আপনার কলামের নাম অনুযায়ী (যেমন: current_pay_scale)
            });
        }

        // 🔹 জেলা
        if ($request->filled('district_id')) {
            $query->whereHas('presentAddress', function ($q) use ($request) {
                $q->where('district_id', $request->district_id);
            });
        }

        // 🔹 উপজেলা
        if ($request->filled('upazila_id')) {
            $query->whereHas('presentAddress', function ($q) use ($request) {
                $q->where('upazila_id', $request->upazila_id);
            });
        }

        // 🔹 রক্তের গ্রুপ
        if ($request->filled('blood_group')) {
            $query->whereHas('personalDetails', function ($q) use ($request) {
                $q->where('blood_group', $request->blood_group);
            });
        }

        // 🔹 PRL তারিখ
        // 🔹 PRL Date (পরবর্তী এক মাসের রেঞ্জ)
        if ($request->filled('prl_date')) {
            $startDate = $request->prl_date; // ইউজারের দেওয়া তারিখ
            $endDate = \Carbon\Carbon::parse($startDate)->addMonth(); // ঐ তারিখ থেকে ১ মাস পরের তারিখ

            $query->whereHas('employee', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('prl_date', [$startDate, $endDate]);
            });
        }

        // 🔹 NID
        if ($request->filled('nid')) {
            $query->whereHas('familyInfo', function ($q) use ($request) {
                $q->where('nid', 'like', '%' . $request->nid . '%');
            });
        }

        // 🔹 বৈবাহিক অবস্থা
        if ($request->filled('marital_status')) {
            $query->whereHas('familyInfo', function ($q) use ($request) {
                $q->where('maritalStatus', $request->marital_status);
            });
        }

        // পেজিনেশন এবং সার্চ ভ্যালু ধরে রাখা
        $users = $query->latest()->paginate(15)->withQueryString();

        // পুনরায় ড্রপডাউন ডাটা পাঠানো (যাতে সার্চের পর ড্রপডাউন খালি না হয়ে যায়)
        $districts = District::orderBy('district_name_bn', 'asc')->get();
        $designations = DB::table('stuff_designations')->select('designation_name_bn')->distinct()->get();

        return view('report.index', compact('users', 'districts', 'designations'));
    }

    /*
    =========================================
    AJAX: Get Upazilas by District
    =========================================
    */
    public function getUpazilas($district_id)
    {
        $upazilas = Upazila::where('district_id', $district_id)
            ->orderBy('name_bn', 'asc')
            ->get(['id', 'name_bn']);
        return response()->json($upazilas);
    }
}
