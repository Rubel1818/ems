<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>{{ $employee->name_bn }} - প্রোফাইল</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            color: #333;
        }

        .form-container {
            background-color: white;
            padding: 40px;
            border: 1px solid #dee2e6;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            max-width: 950px;
            margin: 20px auto;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
            text-decoration: underline;
            font-weight: bold;
        }

        .photo-box {
            width: 120px;
            height: 140px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            float: right;
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            font-size: 16px;
            margin-top: 20px;
            margin-bottom: 10px;
            display: flex;
            align-items: baseline;
        }

        .info-row {
            display: flex;
            margin-bottom: 8px;
            border-bottom: 1px dotted #ccc;
        }

        .info-label {
            width: 250px;
            font-weight: 500;
        }

        .info-value {
            flex: 1;
            padding-left: 10px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        .check-group {
            display: flex;
            gap: 15px;
        }

        @media print {
            .no-print {
                display: none;
            }

            .form-container {
                border: none;
                box-shadow: none;
                width: 100%;
            }
        }
    </style>
</head>

<body>
    @include('employees.head_navbar')
    <div class="container-fluid">
        <div class="row">
            @include('employees.sidebar')
            <main class="col-md-9 col-lg-10 p-4">

                <div class="d-flex justify-content-between no-print mb-3">
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">ফিরে যান</a>
                    <button onclick="window.print()" class="btn btn-danger btn-sm">PDF / প্রিন্ট</button>
                </div>

                <div class="form-container">
                    <div class="photo-box">
                        @if ($employee->photo)
                            <img src="{{ asset('storage/' . $employee->photo) }}"
                                style="max-width:100%; max-height:100%;">
                        @else
                            ছবি
                        @endif
                    </div>

                    <div class="form-header">
                        <h4>সরকারি কর্মচারীর চাকরি সংক্রান্ত তথ্যাদি</h4>
                        <p>(কর্মচারী কর্তৃক পূরণীয়)</p>
                    </div>

                    <div class="section-title">১. ব্যক্তিগত ও পারিবারিক তথ্যাদি</div>

                    <div class="info-row">
                        <div class="info-label">● কর্মচারীর নাম (বাংলায়)</div>
                        <div class="info-value">: {{ $employee->name_bn }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● কর্মচারীর নাম (ইংরেজিতে)</div>
                        <div class="info-value">: {{ $employee->user->name_eng }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● পিতার নাম (বাংলায়)</div>
                        <div class="info-value">: {{ $employee->father_name_bn ?? '' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● মাতার নাম (বাংলায়)</div>
                        <div class="info-value">: {{ $employee->mother_name_bn ?? '' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● জাতীয় পরিচয়পত্র নম্বর</div>
                        <div class="info-value">: {{ $employee->nid ?? '' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● জন্ম তারিখ</div>
                        <div class="info-value">: {{ $employee->birth_date }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● বর্তমান ঠিকানা</div>
                        <div class="info-value">: {{ $employee->present_address ?? '' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● স্থায়ী ঠিকানা</div>
                        <div class="info-value">: {{ optional($employee->district)->district_name_bn }}</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">● বৈবাহিক অবস্থা</div>
                        <div class="info-value">: {{ $employee->marital_status ?? '' }}</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">● ধর্ম</div>
                        <div class="info-value">: {{ $employee->religion ?? '' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● লিঙ্গ</div>

                        <div class="info-value">: {{ $employee->gender ?? '' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● ই-মেইল ঠিকানা</div>
                        <div class="info-value">: {{ $employee->user->email ?? '' }}</div>
                    </div>

                    <p class="mt-3 mb-1">● সন্তান সম্পর্কিত তথ্যাদি:</p>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th width="10%">ক্রমিক</th>
                                <th>নাম (বাংলায়)</th>
                                <th>জন্ম তারিখ</th>
                                <th>জাতীয় পরিচয়পত্র নম্বর</th>
                                <th>মন্তব্য</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>১.</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>২.</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="section-title">২. চাকরি সম্পর্কিত তথ্যাদি</div>

                    <div class="info-row">
                        <div class="info-label">● চাকরিতে যোগদানের তারিখ</div>
                        <div class="info-value">: {{ $employee->joining_date }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● বর্তমান পদের নাম</div>
                        <div class="info-value">: {{ optional($employee->stuffDesignation)->designation_name_bn }}
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● বর্তমান বেতন গ্রেড ও স্কেল</div>
                        <div class="info-value">: {{ $employee->salary_grade ?? '' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● কর্মরত দপ্তর/শাখা</div>
                        <div class="info-value">: {{ optional($employee->section)->section_name_bn }}</div>
                    </div>

                    <p class="mt-3 mb-1">● কর্মরত পদসমূহের বিবরণ:</p>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th rowspan="2">ক্রমিক</th>
                                <th rowspan="2">পদের নাম</th>
                                <th colspan="2">কর্মকাল</th>
                            </tr>
                            <tr>
                                <th>হইতে</th>
                                <th>পর্যন্ত</th>
                            </tr>
                        </thead>
                        <tbody id="historyTableView">
                            @forelse ($histories as $index => $history)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $history->designation->designation_name_bn }}</td>
                                    <td>{{ $history->start_date }}</td>
                                    <td>{{ $history->end_date ?? 'বর্তমান' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">তথ্য নেই</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="section-title">৩. ব্যাংক সংক্রান্ত তথ্যাদি</div>
                    <div class="info-row">
                        <div class="info-label">● ব্যাংক হিসাবের নাম (ইং)</div>
                        <div class="info-value">: {{ $employee->user->name_eng }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● হিসাব নম্বর</div>
                        <div class="info-value">: {{ $employee->bank_account_no ?? '' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● ব্যাংকের নাম ও শাখা</div>
                        <div class="info-value">: {{ $employee->bank_name ?? '' }}, {{ $employee->bank_branch ?? '' }}
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">● রাউটিং নম্বর</div>
                        <div class="info-value">: {{ $employee->routing_number ?? '' }}</div>
                    </div>

                    <div class="no-print mt-5 p-3 border rounded bg-light">
                        <h6><i class="bi bi-plus-circle"></i> নতুন কর্মকাল হিস্ট্রি যোগ করুন</h6>
                        <form method="POST" action="{{ route('employees.histories.store', $employee->id) }}">
                            @csrf
                            <div class="row g-2">
                                <div class="col-md-3"><input type="date" name="start_date"
                                        class="form-control form-control-sm" required></div>
                                <div class="col-md-3">
                                    <select name="section_id" class="form-select form-select-sm" required>
                                        @foreach ($sections as $section)
                                            <option value="{{ $section->id }}">{{ $section->section_name_bn }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="designation_id" class="form-select form-select-sm" required>
                                        @foreach ($designations as $designation)
                                            <option value="{{ $designation->id }}">
                                                {{ $designation->designation_name_bn }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3"><button class="btn btn-success btn-sm w-100">সেভ করুন</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
