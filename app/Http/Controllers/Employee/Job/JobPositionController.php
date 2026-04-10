<?php

namespace App\Http\Controllers\Employee\Job;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\EmployeeJobPosition;
use App\Models\StuffDesignation;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth;
use Symfony\Contracts\Service\Attribute\Required;

class JobPositionController extends Controller
{
    public function create(User $user)
    {

        $sections = \App\Models\Section::all();
        $sectionsFlat = \App\Models\Section::with('parent')->get();
        $sectionsTree = $this->buildTree($sectionsFlat);
        $sectionsJson = $sectionsFlat->toJson();

        $user = Auth::user();
        //$existingPositions = $user->jobPositions()->get();
        $existingPositions = EmployeeJobPosition::where('user_id', $user->id)
            ->with('section', 'designation')
            ->latest()
            ->get();
        // dd($existingPositions);
        $existingDesignations = StuffDesignation::get();
        // dd($existingDesignations);
        return view('user.createForm.positions', compact('user', 'sections', 'sectionsFlat', 'existingPositions', 'existingDesignations', 'sectionsTree', 'sectionsJson'));
    }

    private function buildTree($sections)
    {
        $tree = [];
        $sectionsById = $sections->keyBy('id');

        foreach ($sections as $section) {
            $section->children = collect();
        }

        foreach ($sections as $section) {
            if ($section->parent_id === null) {
                $tree[] = $section;
            } else {
                $parent = $sectionsById[$section->parent_id] ?? null;
                if ($parent) {
                    $parent->children->push($section);
                }
            }
        }

        return collect($tree);
    }
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */ // এই লাইনটি Undefined Method এরর দূর করবে
        $user = Auth::user();

        // ইউজার লগইন না থাকলে এরর হ্যান্ডলিং
        if (!$user) {
            return redirect()->route('login')->with('error', 'অনুগ্রহ করে লগইন করুন।');
        }

        // $request->validate([
        //     'positions' => 'required|array', // নিশ্চিত করুন ডাটা একটি অ্যারে হিসেবে আসছে
        //     'positions.*.designation_id' => 'required|exists:stuff_designations,id',
        //     'positions.*.section_id' => 'required|exists:sections,id',
        //     'positions.*.from_date' => 'required|date',
        //     'positions.*.to_date' => 'nullable|date|after_or_equal:positions.*.from_date',
        //     'positions.*.proof_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        // ]);

        $validated = $request->validate(
            [
                'positions'                     => 'required|array|min:1',
                'positions.*.designation_id'    => 'required|integer|exists:stuff_designations,id',
                'positions.*.section_id'        => 'required|exists:sections,id',
                'positions.*.from_date'         => 'required|date',
                'positions.*.to_date'           => 'nullable|date|after_or_equal:positions.*.from_date',
                'positions.*.proof_file'        => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            ],
            [
                // কাস্টম এরর মেসেজ (বাংলায়)
                'positions.required'               => 'অন্তত একটি পজিশন বা পদের তথ্য প্রদান করতে হবে।',
                'positions.array'                  => 'প্রদত্ত তথ্যগুলো অবশ্যই একটি তালিকা (Array) হতে হবে।',

                'positions.*.designation_id.required' => 'পদবী নির্বাচন করা আবশ্যক।',
                'positions.*.designation_id.exists'   => 'নির্বাচিত পদবীটি আমাদের ডাটাবেজে পাওয়া যায়নি।',

                'positions.*.section_id.required'     => 'শাখা বা সেকশন নির্বাচন করা আবশ্যক।',
                'positions.*.section_id.exists'       => 'নির্বাচিত শাখাটি সঠিক নয়।',

                'positions.*.from_date.required'      => 'শুরুর তারিখ প্রদান করা আবশ্যক।',
                'positions.*.from_date.date'          => 'শুরুর তারিখটি সঠিক ফরম্যাটে হতে হবে।',

                'positions.*.to_date.date'            => 'শেষ তারিখটি সঠিক ফরম্যাটে হতে হবে।',
                'positions.*.to_date.after_or_equal'  => 'শেষ তারিখ অবশ্যই শুরুর তারিখের সমান বা পরের হতে হবে।',

                'positions.*.proof_file.file'         => 'প্রমাণকটি অবশ্যই একটি ফাইল হতে হবে।',
                'positions.*.proof_file.mimes'        => 'ফাইলটি অবশ্যই pdf, jpg অথবা png ফরম্যাটে হতে হবে।',
                'positions.*.proof_file.max'          => 'ফাইল সাইজ ২ মেগাবাইটের বেশি হতে পারবে না।',
            ]
        );

        // নতুন ডাটা সেভ করার আগে পুরনো ডাটা মুছে ফেলতে চাইলে নিচের লাইনটি আনকমেন্ট করুন
        // $user->jobPositions()->delete();

        foreach ($request->positions as $index => $position) {
            // যদি রিকোয়েস্টে 'id' থাকে (যা আমরা হিডেন ফিল্ডে পাঠিয়েছি), তবে সেটি দিয়ে আপডেট হবে।
            // আইডি না থাকলে নতুন রেকর্ড তৈরি হবে。
            $proofFilePath = null;
            $proofFile = $request->file("positions.{$index}.proof_file");
            if ($proofFile && $proofFile->isValid()) {
                $proofFilePath = $proofFile->store('position_proofs', 'public');
            }

            $jobPositionInfos = $user->jobPositions()->updateOrCreate(
                ['id' => $request->id ?? null], // সার্চ কন্ডিশন
                [
                    'designation_id' => $position['designation_id'],
                    'section_id'     => $position['section_id'],
                    'from_date'      => $position['from_date'],
                    'to_date'        => $position['to_date'] ?? null,
                    'proof_file'     => $proofFilePath ?? ($user->jobPositions()->find($request->id)->proof_file ?? null),
                ]
            );
        }
        //  $message = 'তথ্য নতুন যোগ করা হয়েছে।';
        if ($jobPositionInfos->wasRecentlyCreated) {
            $message = 'তথ্য নতুন যোগ করা হয়েছে।';
        } elseif ($jobPositionInfos->wasChanged()) {
            $message = 'তথ্য সফলভাবে আপডেট করা হয়েছে।';
        } else {
            $message = 'কোনো পরিবর্তন করা হয়নি।';
        }
        return back()->with('success', $message);
    }
    public function destroy($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // ইউজার লগইন না থাকলে এরর হ্যান্ডলিং
        if (!$user) {
            return redirect()->route('login')->with('error', 'অনুগ্রহ করে লগইন করুন।');
        }

        $position = EmployeeJobPosition::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$position) {
            return back()->with('error', 'পদায়নের তথ্য পাওয়া যায়নি বা আপনি অনুমোদিত নন।');
        }

        $position->delete();

        return back()->with('success', 'পদায়নের তথ্য সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
