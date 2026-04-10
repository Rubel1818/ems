<?php

namespace App\Http\Controllers\Employee\Job;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeHigherScale;
use App\Models\PayScale;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\HigherScale;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth;

class HigherScaleController extends Controller
{
    public function create()
    {
        $payScales = PayScale::all();
        $userId = Auth::user()->id;
        $higherScales = EmployeeHigherScale::where('user_id', $userId)->latest()->get();
        //dd($higherScales);
        return view('user.createForm.higher-scale', compact('userId', 'payScales', 'higherScales'));
    }
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'id' => 'nullable|exists:employee_higher_scales,id', // টেবিলের নাম অনুযায়ী চেক করুন
            'higher_scales' => 'required|array',
            'higher_scales.*.receive_date' => 'required|date',
            'higher_scales.*.pay_scale_id' => 'required|exists:pay_scales,id',
            'higher_scales.*.pay_grade_id' => 'required|exists:pay_scales,id',
            'higher_scales.*.proof' => 'nullable|file|mimes:pdf,jpg,png|max:2048', // ফাইল ভ্যালিডেশন
        ]);

        $message = 'কোনো পরিবর্তন করা হয়নি।';

        foreach ($request->higher_scales as $index => $scaleData) {

            // ১. ফাইল হ্যান্ডেল করা
            if ($request->hasFile("higher_scales.{$index}.proof")) {
                $file = $request->file("higher_scales.{$index}.proof");
                $fileName = time() . '_' . $file->getClientOriginalName();
                // ফাইলটি storage/app/public/higher_scales এ সেভ হবে
                $path = $file->storeAs('higher_scales', $fileName, 'public');

                // ডাটাবেস অ্যারেতে পাথটি ঢুকিয়ে দিন
                $scaleData['proof'] = $path;
            }

            // ২. আপডেট অথবা ক্রিয়েট লজিক
            // যদি ফর্মে লুকানো 'id' থাকে, তবে সেটি দিয়ে আপডেট হবে, না থাকলে নতুন তৈরি হবে
            $jobHigherScaleInfo = $user->higherScales()->updateOrCreate(
                ['id' => $request->id],
                $scaleData
            );

            // ৩. মেসেজ সেট করা
            if ($jobHigherScaleInfo->wasRecentlyCreated) {
                $message = 'তথ্য নতুন যোগ করা হয়েছে।';
            } elseif ($jobHigherScaleInfo->wasChanged()) {
                $message = 'তথ্য সফলভাবে আপডেট করা হয়েছে।';
            }
        }

        return back()->with('success', $message);
    }
    public function destroy($id)
    {
        $higherScale = EmployeeHigherScale::findOrFail($id);
        $higherScale->delete();

        return back()->with('success', 'উচ্চতর স্কেল তথ্য মুছে ফেলা হয়েছে');
    }
}
