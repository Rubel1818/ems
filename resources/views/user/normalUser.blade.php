{{-- @include('employees.header') --}}
@extends('user.createForm.layout')
<style>
    .page-wrapper {
        display: flex;
        min-height: 100vh;
        background-color: #f4f7f6;
        
        
    }

    .main-content {
        flex: 1;
        padding: 0px;
        transition: all 0.3s;
        
      
    }

    /* সরকারি ফরম ফরম্যাট স্টাইল */
    .form-container {
        background: #fff;
        padding: 40px;
        border: 1px solid #ccc;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        /* max-width: 1000px; */
        margin: 0 auto;
        font-family: 'Nikosh', 'SolaimanLipi', sans-serif;
        font-size: 16px;
       
    }

    .form-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .photo-box {
        width: 120px;
        height: 140px;
        border: 1px solid #000;
        float: right;
        text-align: center;
        line-height: 140px;
        font-size: 14px;
        overflow: hidden;
    }

    .section-header {
        background-color: #f2f2f2;
        padding: 5px 10px;
        font-weight: bold;
        border: 1px solid #ddd;
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
    }

    .data-row {
        display: flex;
        border-bottom: 1px dotted #ccc;
        padding: 4px 0;
        align-items: flex-start;
    }

    .data-label {
        width: 35%;
        font-weight: bold;
        font-size: 14px;
    }

    .data-value {
        width: 65%;
        font-size: 14px;
    }

    table.data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        margin-bottom: 15px;
    }

    table.data-table th,
    table.data-table td {
        border: 1px solid #000;
        padding: 5px;
        text-align: center;
        font-size: 16px;
    }

    @media print {

        .sidebar,
        .navbar,
        .btn-print,
        .alert {
            display: none !important;
        }

        .page-wrapper {
            display: block;
        }

        .main-content {
            padding: 0;
        }

        .form-container {
            border: none;
            box-shadow: none;
            width: 100%;
            max-width: 100%;
            padding: 10px;
            font-size: 16px;
        }
    }

    .clearfix::after {
        content: "";
        clear: both;
        display: table;
    }
</style>
@section('content')
    <div class="page-wrapper">

        <div class="main-content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (Auth::user()->status === 'submitted')
                    <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-info-circle me-1"></i>
                        আপনার তথ্য বর্তমানে <b>পর্যবেক্ষণাধীন</b> অবস্থায় আছে।
                    </div>
                @else
                    <div class="form-container">
                        @role('stuff')
                            <form action="{{ route('user.final.submit') }}" method="POST">
                                @csrf

                                @php
                                    $today = now();
                                    //dd($siteSettings);
                                    $isOpen = false;

                                    // অ্যাডমিন প্যানেল থেকে সেট করা তারিখ অনুযায়ী চেক করা
                                    if (
                                        isset($siteSettings) &&
                                        $siteSettings->submission_start &&
                                        $siteSettings->submission_end
                                    ) {
                                        $isOpen = $today->between(
                                            $siteSettings->submission_start,
                                            $siteSettings->submission_end,
                                        );
                                    }

                                    $status = auth()->user()->status;
                                @endphp

                                @if ($isOpen)
                                    {{-- সময়সীমা খোলা থাকলে স্ট্যাটাস চেক করবে --}}
                                    @if (!in_array($status, ['submitted', 'approved']))
                                        <button type="submit" class="btn btn-primary"
                                            style="font-family: 'Nikosh', sans-serif;">
                                            <i class="bi bi-send-fill me-2"></i> চূড়ান্ত প্রেরণ করুন
                                        </button>
                                    @else
                                        <div class="alert alert-info py-2 shadow-sm" style="font-family: 'Nikosh', sans-serif;">
                                            {{-- <i class="bi bi-info-circle me-1"></i> --}}
                                            আপনার তথ্য
                                            <b>{{ $status === 'approved' ? 'অনুমোদিত হয়েছে' : 'অনুমোদনের অপেক্ষারত' }}</b>

                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-warning py-2 shadow-sm" style="font-family: 'Nikosh', sans-serif;">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                        তথ্য প্রেরণের সময়সীমা নির্ধারিত হলে এখানে একটি বাটন চালু হবে।
                                    </div>
                                @endif
                            </form>
                        @endrole

                        <div class="clearfix">
                            <div class="photo-box">
                                @if ($employees->personalDetails && $employees->personalDetails->photo)
                                    <img src="{{ asset('storage/' . $employees->personalDetails->photo) }}"
                                        alt="Employee Photo" style="width: 70%; height: 70%; object-fit: cover;">
                                @else
                                    ছবি
                                @endif
                            </div>
                            <div class="form-header">
                                <h4 class="fw-bold mb-0">সরকারি কর্মচারীর চাকুরির সংক্রান্ত তথ্যাদি</h4>
                                <p>(কর্মচারী কর্তৃক পূরণীয়)</p>
                            </div>
                        </div>

                        @if ($employees)
                            {{-- ১. ব্যক্তিগত ও পারিবারিক তথ্যাদি --}}
                            <div class="section-header">• ব্যক্তিগত ও পারিবারিক তথ্যাদি</div>

                            <div class="data-row">
                                <div class="data-label">• কর্মচারীর নাম (বাংলায়)</div>
                                <div class="data-value">: {{ $employees->name_ban }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• কর্মচারীর নাম (ইংরেজিতে)</div>
                                <div class="data-value">: {{ $employees->name_eng }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• পিতার নাম (বাংলায়)</div>
                                <div class="data-value">: {{ $employees->personalDetails->father_name_bn ?? '---' }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• পিতার নাম (ইংরেজিতে)</div>
                                <div class="data-value">: {{ $employees->personalDetails->father_name_en ?? '---' }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• মাতার নাম (বাংলায়)</div>
                                <div class="data-value">: {{ $employees->personalDetails->mother_name_bn ?? '---' }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• মাতার নাম (ইংরেজিতে)</div>
                                <div class="data-value">: {{ $employees->personalDetails->mother_name_en ?? '---' }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• জাতীয় পরিচয়পত্র নম্বর</div>
                                <div class="data-value">: {{ bn_num($employees->nid) }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• জন্ম তারিখ</div>
                                <div class="data-value">: {{ bn_date($employees->personalDetails->birth_date ?? '---') }}
                                </div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• বর্তমান ঠিকানা (বাংলায়)</div>
                                <div class="data-value">: {{ $employees->presentAddress->address_bn ?? '---' }},
                                    উপজেলা: {{ $employees->presentAddress->upazilas->name_bn ?? '---' }},
                                    জেলা: {{ $employees->presentAddress->district->district_name_bn ?? '---' }}
                                </div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• স্থায়ী ঠিকানা (বাংলায়)</div>
                                <div class="data-value">: {{ $employees->personalDetails->permanent_address_bn ?? '---' }},
                                    উপজেলা: {{ $employees->personalDetails->upazila->name_bn ?? '---' }},
                                    জেলা: {{ $employees->personalDetails->permanentDistrict->district_name_bn ?? '---' }}
                                </div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• বৈবাহিক অবস্থা</div>
                                <div class="data-value">: {{ $employees->familyInfo->maritalStatus ?? '---' }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• বিবাহের প্রমাণক </div>
                                <div class="data-value">:
                                    @if ($employees->familyInfo && $employees->familyInfo->marriage_certificate)
                                        <a href="{{ asset('storage/' . $employees->familyInfo->marriage_certificate) }}"
                                            class="btn btn-sm btn-outline-primary py-0" download>
                                            <i class="bi bi-download"></i> প্রমাণক
                                        </a>
                                    @else
                                        <span class="text-muted">---</span>
                                    @endif
                                </div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• স্বামী/স্ত্রীর নাম(বাংলায়) </div>
                                <div class="data-value">: {{ $employees->familyInfo->spouse_name_bn ?? '---' }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• স্বামী/স্ত্রীর নাম(ইংরেজিতে) </div>
                                <div class="data-value">: {{ $employees->familyInfo->spouse_name_en ?? '---' }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• স্বামী/স্ত্রীর জন্ম তারিখ </div>
                                <div class="data-value">: {{ bn_date($employees->familyInfo->spouse_dob ?? '---') }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• স্বামী/স্ত্রীর জাতীয় পরিচয় পত্র নম্বর </div>
                                <div class="data-value">:
                                    {{ bn_num($employees->familyInfo->spouse_nid_birth_reg ?? '---') }}
                                </div>
                            </div>

                            <div class="data-row">
                                <div class="data-label">• নিজের রক্তের গ্রুপ</div>
                                <div class="data-value">:

                                    {{ $employees->personalDetails->blood_group ?? '---' }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• মোবাইল নম্বর</div>
                                <div class="data-value">: {{ bn_num(Auth::user()->mobile) }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• ধর্ম</div>
                                <div class="data-value">: {{ $employees->personalDetails->religion ?? '---' }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• লিঙ্গ</div>
                                @if ($employees->personalDetails?->gender === 'male')
                                    <div class="info-value">: পুরুষ</div>
                                @elseif($employees->personalDetails?->gender === 'female')
                                    <div class="info-value">: মহিলা</div>
                                @else
                                    <div class="info-value">: ---</div>
                                @endif
                            </div>
                            <div class="data-row">
                                <div class="data-label">• ই-মেইল ঠিকানা</div>
                                <div class="data-value">: {{ Auth::user()->email }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• ই-টিআইএন নম্বর</div>
                                <div class="data-value">: {{ bn_num($employees->personalDetails->etin_number ?? '---') }}
                                </div>
                            </div>

                            {{-- সন্তান সম্পর্কিত তথ্যাদি --}}
                            <p class="section-header">• সন্তান সম্পর্কিত তথ্যাদি:</p>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ক্রমিক</th>
                                        <th>নাম (বাংলায়)</th>
                                        <th>নাম (ইংরেজিতে)</th>
                                        <th>জন্ম তারিখ</th>
                                        <th>জন্ম নিবন্ধন/NID নম্বর</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employees->children as $key => $child)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $child->name_bn }}</td>
                                            <td>{{ $child->name_en }}</td>
                                            <td>{{ bn_date($child->dob) }}</td>
                                            <td>{{ bn_num($child->nid_birth_reg) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">তথ্য পাওয়া যায়নি</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            {{-- ২. চাকুরি সম্পর্কিত তথ্যাদি --}}
                            <div class="section-header">• চাকুরি সম্পর্কিত তথ্যাদি</div>
                            <div class="data-row">
                                <div class="data-label">• চাকরিতে যোগদানের তারিখ</div>
                                <div class="data-value">: {{ bn_date($employees->JobInfo->joining_date ?? '---') }}</div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• প্রথম যোগদানের তারিখের পদের নাম</div>
                                <div class="data-value">:
                                    {{ $employees->JobInfo->firstStuffDesignation->designation_name_bn ?? '---' }}</div>
                            </div>
                            {{-- 
                        <div class="data-row">
                            <div class="data-label">• বর্তমান পদের নাম (বাংলায়)</div>
                            <div class="data-value">:
                                {{ $employees->JobInfo->currentStuffDesignation->designation_name_bn ?? '---' }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-label">• বর্তমান বেতন গ্রেড ও স্কেল</div>
                            <div class="data-value">: {{ bn_num($employees->JobInfo->currentPayScale->grade ?? '') }}
                                তম
                                গ্রেড
                                ({{ bn_num($employees->JobInfo->currentPayScale->start_salary ?? '') }} -
                                {{ bn_num($employees->JobInfo->currentPayScale->end_salary ?? '') }})</div>
                        </div>
                        <div class="data-row">
                            <div class="data-label">• বর্তমান পদে যোগদানের তারিখ</div>
                            <div class="data-value">:
                                {{ bn_date($employees->JobInfo->current_post_joining_date ?? '---') }}</div>
                        </div>

                        <div class="data-row">
                            <div class="data-label">• কর্মরত দপ্তর/শাখা</div>
                            <div class="data-value">:
                                {{ $employees->JobInfo->currentSection->section_name_bn ?? '---' }}
                            </div>
                        </div> --}}



                            <div class="data-row">
                                <div class="data-label">• চাকরিতে স্থায়ীকরণের তারিখ</div>
                                <div class="data-value">: {{ bn_date($employees->JobInfo->permanent_date ?? '---') }}
                                </div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• ভবিষ্য তহবিলের হিসাব নম্বর</div>
                                <div class="data-value">: {{ bn_num($employees->JobInfo->gpf_account_number ?? '---') }}
                                </div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">• ভবিষ্য তহবিলের প্রকৃতি</div>
                                <div class="data-value">: {{ $employees->JobInfo->gpf_type ?? '---' }}</div>
                            </div>


                            {{-- বর্তমান কর্মস্থলের বিবরন --}}
                            <p class="section-header">• বর্তমান কর্মস্থল:</p>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="bg-light">
                                        <tr class="text-center">
                                            <th>ক্রমিক</th>
                                            <th>বর্তমান পদের নাম (বাংলায়)</th>
                                            <th>বর্তমান বেতন গ্রেড ও স্কেল</th>
                                            <th>বর্তমান বেতন স্কেল</th>
                                            <th>বর্তমান পদে যোগদানের তারিখ</th>
                                            <th>কর্মরত দপ্তর/শাখা</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="text-center">
                                            {{-- বর্তমান পদের নাম --}}
                                            <td>
                                                {{ bn_num($key ?? ' ') }}</td>
                                            <td>
                                                {{ $employees->JobInfo->currentStuffDesignation->designation_name_bn ?? '---' }}
                                            </td>

                                            {{-- বর্তমান বেতন গ্রেড ও স্কেল --}}
                                            <td>
                                                @if (isset($employees->JobInfo->currentPayScale))
                                                    {{ bn_num($employees->JobInfo->currentPayScale->grade) }} তম গ্রেড <br>
                                                @else
                                                    ---
                                                @endif
                                            </td>
                                            <td>

                                                {{ bn_num($employees->JobInfo->currentPayScale->start_salary ?? ' ') }}
                                                -
                                                {{ bn_num($employees->JobInfo->currentPayScale->end_salary ?? ' ') }}
                                            </td>

                                            {{-- বর্তমান পদে যোগদানের তারিখ --}}
                                            <td>
                                                {{ isset($employees->JobInfo->current_post_joining_date) ? bn_date($employees->JobInfo->current_post_joining_date) : '---' }}
                                            </td>

                                            {{-- কর্মরত দপ্তর/শাখা --}}
                                            <td>
                                                {{ $employees->JobInfo->currentSection->section_name_bn ?? '---' }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>


                            @role('admin|Ictadmin|employee')
                                <div class="data-row">
                                    <div class="data-label">• স্ক্যানকৃত সার্ভিসবুক </div>
                                    <div class="data-value">:
                                        @if (!empty($employees->serviceBook->file_path))
                                            <a href="{{ asset('storage/' . $employees->serviceBook->file_path) }}"
                                                class="btn btn-sm btn-outline-primary" target="_blank" download>
                                                <i class="bi bi-download me-1"></i> ফাইল দেখুন
                                            </a>
                                            ফাইল আপলোডকারী: {{ $employees->serviceBook->uploader->name_ban ?? '---' }}
                                        @else
                                            <span class="text-muted">সংযুক্ত নেই</span>
                                        @endif
                                    </div>
                                </div>



                                {{-- বিভাগীয় মামলার তথ্য যোগ করা --}}


                                <p class="section-header">• বিভাগীয় মামলার তথ্য:</p>
                                @php
                                    $disciplinaryActions =
                                        $employees->disciplinaryActions->where('has_case', 'yes') ?? collect();
                                @endphp
                                @if ($disciplinaryActions->count() > 0)
                                    <table class="data-table">
                                        <thead>
                                            <tr>
                                                <th>রায়ের তারিখ</th>
                                                <th>শাস্তির ধরন</th>
                                                <th>শাস্তির বিবরণ</th>
                                                <th>আদেশের কপি</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($disciplinaryActions as $action)
                                                <tr>
                                                    <td>{{ bn_date($action->judgment_date) }}</td>
                                                    <td>{{ $action->punishment_type }}</td>
                                                    <td>{{ $action->punishment_details }}</td>
                                                    <td>
                                                        @if ($action->case_file)
                                                            <a href="{{ asset('storage/' . $action->case_file) }}"
                                                                class="btn btn-sm btn-primary" download>
                                                                <i class="bi bi-download"></i> ফাইল
                                                            </a>
                                                        @else
                                                            ---
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <span class="text-muted">কোনো তথ্য নেই</span>
                                @endif
                            @endrole
                            {{-- কর্মরত পদসমূহের বিবরণ --}}
                            <p class="section-header">• কর্মরত পদসমূহের বিবরণ:</p>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ক্রমিক</th>
                                        <th>পদের নাম</th>
                                        <th>কর্মকাল</th>
                                        <th>প্রমানক</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employees->jobPositions as $key => $position)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $position->section->section_name_bn ?? '---' }}</td>
                                            <td>{{ bn_date($position->from_date ?? '') }} থেকে
                                                {{ bn_date($position->to_date ?? '') }}</td>

                                            </td>
                                            <td>
                                                @if ($position->proof_file)
                                                    <a href="{{ asset('storage/' . $position->proof_file) }}"
                                                        class="btn btn-sm btn-primary" download>
                                                        ফাইল
                                                    </a>
                                                @else
                                                    ---
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">তথ্য পাওয়া যায়নি</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{-- পদোন্নতি সংক্রান্ত তথ্যাদি --}}
                            <p class="section-header">• পদোন্নতি সংক্রান্ত তথ্যাদি:</p>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ক্রমিক</th>
                                        <th>পদের নাম</th>
                                        <th>পদোন্নতির তারিখ</th>
                                        <th>বেতন গ্রেড</th>
                                        <th>বেতন স্কেল</th>
                                        <th>প্রমানক</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employees->promotions as $key => $promo)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $promo->designation->designation_name_bn ?? '---' }}</td>
                                            <td>{{ bn_date($promo->promotion_date) }}</td>
                                            <td>{{ bn_num($promo->payScale->grade ?? '') }}</td>
                                            <td>{{ bn_num($promo->payScale->start_salary ?? '') }} -
                                                {{ bn_num($promo->payScale->end_salary ?? '') }}</td>
                                            <td>
                                                @if ($promo->proof_file)
                                                    <a href="{{ asset('storage/' . $promo->proof_file) }}"
                                                        class="btn btn-sm btn-primary" download>
                                                        ফাইল
                                                    </a>
                                                @else
                                                    ---
                                                @endif
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">তথ্য পাওয়া যায়নি</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            {{-- উচ্চতর স্কেলের তথ্যাদি --}}
                            <p class="section-header">• উচ্চতর স্কেলের তথ্যাদি:</p>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ক্রমিক</th>
                                        <th>প্রাপ্তির তারিখ</th>
                                        <th>বেতন গ্রেড</th>
                                        <th>বেতন স্কেল</th>
                                        <th>প্রমানক</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employees->higherScales as $key => $scale)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ bn_date($scale->receive_date) }}</td>
                                            <td>{{ bn_num($scale->payGrade->grade ?? '') }} তম গ্রেড</td>
                                            <td>{{ bn_num($scale->payScale->start_salary ?? '') }} -
                                                {{ bn_num($scale->payScale->end_salary ?? '') }}</td>

                                            <td>
                                                @if ($scale->proof)
                                                    <a href="{{ asset('storage/' . $scale->proof) }}"
                                                        class="btn btn-sm btn-primary" download>
                                                        ফাইল
                                                    </a>
                                                @else
                                                    ---
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">তথ্য পাওয়া যায়নি</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{-- শ্রান্তি বিনোদন ছুটি সম্পর্কিত তথ্যাদি --}}
                            <p class="section-header">• ছুটি সম্পর্কিত তথ্যাদি:</p>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ক্রমিক</th>
                                        <th>ছুটির ধরন</th>
                                        <th>ছুটি ভোগের তারিখ</th>
                                        <th>আদেশের তারিখ ও স্মারক নম্বর</th>
                                        <th>প্রমাণক</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employees->leaveInfos as $key => $leave)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $leave->leave_type }}</td>
                                            <td>{{ bn_date($leave->leave_date) }}</td>
                                            <td>{{ $leave->order_details ?? '' }}</td>
                                            <td>
                                                @if ($leave->proof_file)
                                                    <a href="{{ asset('storage/' . $leave->proof_file) }}"
                                                        class="btn btn-sm btn-primary" download>
                                                        ফাইল
                                                    </a>
                                                @else
                                                    ---
                                                @endif
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">তথ্য পাওয়া যায়নি</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            {{--  ব্যাংক সংক্রান্ত তথ্যাদি --}}
                            <div class="section-header">• ব্যাংক সংক্রান্ত তথ্যাদি</div>



                            <table class="data-table">
                                <thead class="data-table">
                                    <tr>
                                        <th>ক্রমিক</th>
                                        <th>ব্যাংক হিসাবের নাম (ইংরেজিতে)</th>
                                        <th>হিসাব নম্বর</th>
                                        <th>ব্যাংক নাম</th>
                                        <th>শাখা নাম</th>
                                        <th>রাউটিং নম্বর</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($employees->bankAccounts as $index => $bankAccount)
                                        <tr>
                                            <td>{{ bn_num($index + 1) }}</td>
                                            <td>{{ $bankAccount->account_name ?? '---' }}</td>
                                            <td>{{ bn_num($bankAccount->account_number ?? '---') }}</td>
                                            <td>{{ $bankAccount->bank_name ?? '---' }}</td>
                                            <td>{{ $bankAccount->branch_name ?? '---' }}</td>
                                            <td>{{ bn_num($bankAccount->routing_number ?? '---') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif

                        <div class="text-end mt-5 btn-print">
                            <button class="btn btn-dark" onclick="window.history.back()">
                                <i class="bi bi-arrow-left"></i> Back
                            </button>
                            <button class="btn btn-dark" onclick="window.print()">
                                <i class="bi bi-printer"></i> প্রিন্ট করুন
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function disableButton(form) {
            let btn = form.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerText = "প্রেরণ হচ্ছে...";
        }
    </script>
@endsection

