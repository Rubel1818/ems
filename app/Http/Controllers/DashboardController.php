<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\EmployeePersonalDetail; // Personal Detail মডেল
use App\Models\EmployeeJobInfo; // Job Info মডেল
use App\Models\EmployeePresentAddress; // Address মডেল
use App\Models\EmployeePayscaleInfo; // Payscale Info মডেল (যদি আলাদা হয়)
use Illuminate\Http\Request;
use App\Models\Section;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;


class DashboardController extends Controller
{
    public function index()
    {
        $user = auth::user();
        if (auth()->check()) {
            $userStatus = auth()->user()->status;
            // যদি স্ট্যাটাস approved হয়
            if ($userStatus === 'approved') {
                $message = [
                    'title' => "অভিনন্দন!!",
                    'body' => "$user->name_ban আপনার তথ্য অনুমোদিত হয়েছে।",
                    'footer' => "আপনি আর কোনো পরিবর্তন করতে পারবেন না।"
                ];
            }
            // যদি ড্রাফট না হয় এবং এপ্রুভডও না হয় (অর্থাৎ পেন্ডিং বা সাবমিটেড)
            elseif ($userStatus === 'submitted') {
                $message = [
                    'title' => "অভিনন্দন!!",
                    'body' => "$user->name_ban আপনার তথ্য সফলভাবে জমা হয়েছে।",
                    'footer' => "আপনার তথ্য পর্যালোচনা চলছে.... ... .."
                ];
            } elseif ($userStatus === 'rejected') {
                $message = [
                    'title' => "দুঃখিত!!",
                    'body' => "$user->name_ban আপনার তথ্যে ভুল থাকায়, আপনার তথ্য অনুমোদিত হয়নি।",
                    'footer' => "সঠিক তথ্য দিয়ে আবার চেষ্টা করুন।"
                ];
            } elseif ($userStatus === 'null') {
                $message = [
                    'title' => "স্বাগতম!!",
                    'body' => "$user->name_eng",
                    'footer' => " "
                ];
            } else {
                $message = [
                    'title' => "স্বাগতম!!",
                    'body' => "$user->name_ban আপনার ব্যাক্তিগত ও চাকুরী সংক্রান্ত তথ্য সম্পূর্ণ করুন",
                    'footer' => " "
                ];
            }
        }
        return view('employees.dashboard', compact('message'));
    }

    public function dashboard()
    {
        // ১. সর্বমোট কর্মচারী সংখ্যা
        // ১. সর্বমোট অনুমোদিত স্টাফ সংখ্যা
        $totalEmployees = User::where('status', 'approved')
            ->role('stuff') // Spatie Permission স্কোপ
            ->count();

        // $nextMonthPRL = EmployeePersonalDetail::whereBetween('prl_date', [now(), now()->addMonth()])
        //     ->count();

        // ১. বর্তমান তারিখ
        $today = now();

        // ২. ১ মাস পরের তারিখ
        $nextMonth = now()->addMonth();

        // ৩. জন্ম তারিখের ওপর ভিত্তি করে PRL হিসাব (৫৯ বছর বয়সে অবসর)
        // এখানে আমরা ঐসব ইউজারদের খুঁজছি যাদের জন্ম তারিখ থেকে ৫৯ বছর যোগ করলে বর্তমান এবং আগামী ১ মাসের মধ্যে পড়ে
        $nextMonthPRL = EmployeePersonalDetail::whereNotNull('birth_date')
            ->whereRaw("DATE_ADD(birth_date, INTERVAL 59 YEAR) BETWEEN ? AND ?", [
                $today->toDateString(),
                $nextMonth->toDateString()
            ])
            ->count();

        $sectionStats = EmployeeJobInfo::join('sections', 'employee_job_infos.cr_sections_id', '=', 'sections.id')
            ->select('sections.section_name_bn as section_name', \DB::raw('count(*) as count'))
            ->groupBy('sections.section_name_bn')
            ->get();


        // User -> presentAddress (EmployeePresentAddress) রিলেশন অনুযায়ী
        $districtStats = EmployeePersonalDetail::join('districts', 'employee_personal_details.permanent_district_id', '=', 'districts.id')
            ->select('districts.district_name_bn as district_name', \DB::raw('count(*) as count'))
            ->groupBy('districts.district_name_bn')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();


        // User -> jobInfo এর সাথে payscale_grade_id এর সম্পর্ক ধরে
        $gradeStats = EmployeeJobInfo::join('pay_scales', 'employee_job_infos.fr_payscale_id', '=', 'pay_scales.id')
            ->select('pay_scales.grade', \DB::raw('count(*) as count'))
            ->groupBy('pay_scales.grade')
            ->orderBy('pay_scales.grade', 'asc')
            ->get();

        // ৬. রক্তের গ্রুপ স্ট্যাটাস
        // User -> personalDetails রিলেশন অনুযায়ী
        $bloodGroupStats = EmployeePersonalDetail::select('blood_group', \DB::raw('count(*) as count'))
            ->whereNotNull('blood_group')
            ->groupBy('blood_group')
            ->get();

        return view('admin.dashboard', compact(
            'totalEmployees',
            'nextMonthPRL',
            'sectionStats',
            'districtStats',
            'gradeStats',
            'bloodGroupStats'
        ));
    }

    public function lockView()
    {
        $user = auth::user();
        return view('user.lockdashboard');
    }
}
