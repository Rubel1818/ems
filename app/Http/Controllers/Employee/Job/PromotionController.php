<?php

namespace App\Http\Controllers\Employee\Job;

use App\Http\Controllers\Controller;
use App\Models\EmployeePromotion;
use App\Models\StuffDesignation;
use App\Models\PayScale;
use App\Models\User;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PromotionController extends Controller
{
    public function create(User $user)
    {

        //dd($user->id);
        $designations = StuffDesignation::all();
        $payGrades = PayScale::all();

        // Fetch existing promotions for this user to display in the list
        $promotions = EmployeePromotion::where('user_id', $user->id)
            ->with(['designation', 'payGrade'])
            ->latest()
            ->get();
        //where('user_id', $user->id)
        //->with(['designation', 'payGrade'])
        //->latest()
        // ->get();
        //dd($promotions);
        return view('user.createForm.promotions', compact('user', 'designations', 'payGrades', 'promotions'));


        //$designations = \App\Models\StuffDesignation::all();
        // $payGrades = \App\Models\PayScale::all();
        //return view('user.createForm.promotions', compact('user', 'designations', 'payGrades'));
    }
    public function store(Request $request, User $user)
    {
        /** @var \App\Models\User $user */ // এই লাইনটি Undefined Method এরর দূর করবে    
        $user = Auth::user();
        $request->validate([
            'promotions.*.stuff_designation_id' => 'required|exists:stuff_designations,id',
            'promotions.*.promotion_date' => 'required|date',
            'promotions.*.pay_scale_id' => 'nullable|exists:pay_scales,id',
            'promotions.*.pay_grade_id' => 'nullable|exists:pay_scales,id',
            'promotions.*.proof_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        foreach ($request->promotions as $index => $promotion) {
            // যদি রিকোয়েস্টে 'id' থাকে, তবে সেটি দিয়ে আপডেট হবে, না থাকলে নতুন তৈরি হবে।
            $proofFilePath = null;
            $proofFile = $request->file("promotions.{$index}.proof_file");
            if ($proofFile && $proofFile->isValid()) {
                $proofFilePath = $proofFile->store('promotion_proofs', 'public');
            }

            $jobPromotionInfos = $user->promotions()->updateOrCreate(
                ['id' => $request->id ?? null], // সার্চ কন্ডিশন (প্রাইমারি কি)
                [
                    'stuff_designation_id' => $promotion['stuff_designation_id'],
                    'promotion_date'       => $promotion['promotion_date'],
                    'pay_grade_id'         => $promotion['pay_grade_id'],
                    'pay_scale_id'         => $promotion['pay_scale_id'],
                    'proof_file'           => $proofFilePath ?? ($request->id ? $user->promotions()->find($request->id)->proof_file ?? null : null),
                ]
            );
        }
        if ($jobPromotionInfos->wasRecentlyCreated) {
            $message = 'তথ্য নতুন যোগ করা হয়েছে।';
        } elseif ($jobPromotionInfos->wasChanged()) {
            $message = 'তথ্য সফলভাবে আপডেট করা হয়েছে।';
        } else {
            $message = 'কোনো পরিবর্তন করা হয়নি।';
        }
        return back()->with('success', $message);
    }
    public function destroy($id)
    {
        // ১. আইডি দিয়ে রেকর্ডটি খুঁজে বের করা
        $promotion = \App\Models\EmployeePromotion::findOrFail($id);

        // ২. ডিলিট করা
        $promotion->delete();

        // ৩. আগের পেজে ফিরে যাওয়া
        return back()->with('success', 'পদোন্নতির তথ্য সফলভাবে মুছে ফেলা হয়েছে');
    }
}
