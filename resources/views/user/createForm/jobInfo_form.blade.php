@extends('user.createForm.layout')
@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Nikosh', sans-serif;
        }

        /* ড্রপডাউন সাব-মেনু ডিজাইন */
        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu .submenu {
            display: none;
            position: absolute;
            left: 100%;
            top: 0;
            min-width: 200px;
            background: #fff;
            border: 1px solid #ddd;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        @media (min-width: 992px) {
            .dropdown-submenu:hover>.submenu {
                display: block;
            }
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #0d6efd;
        }
    </style>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ১. তথ্য তালিকা (Table View) --}}
    @if ($jobInfos->count() > 0)
        <div>
            <h5 class="fw-bold mb-4 text-dark">
                <i class="bi bi-list-ul me-2 text-primary"></i> চাকরি সম্পর্কিত তথ্যসমূহ
            </h5>

            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-dark">
                            <tr>
                                <th class="ps-4 py-3">পদবি ও শাখা</th>
                                <th class="py-3">তারিখসমূহ</th>
                                <th class="py-3">জিপিএফ ও অন্যান্য তথ্য</th>
                                <th class="text-center py-3">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jobInfos as $info)
                                <tr>
                                    <td class="ps-4">
                                        <div>
                                            প্রথম পদবি:
                                            {{ $info->firstStuffDesignation->designation_name_bn ?? 'N/A' }}
                                        </div>
                                        <div>বর্তমান পদবি:
                                            {{ $info->currentStuffDesignation->designation_name_bn ?? 'N/A' }}
                                        </div>
                                        <small>বর্তমান দপ্তর/শাখা:
                                            {{ $info->currentSection->section_name_bn ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <div>
                                            চাকুরীতে প্রথম যোগদানের:
                                            {{ $info->joining_date ? bn_date(\Carbon\Carbon::parse($info->joining_date)->format('d/m/Y')) : 'N/A' }}
                                        </div>
                                        <div>স্থায়ীকরণ:
                                            {{ $info->permanent_date ? bn_date(\Carbon\Carbon::parse($info->permanent_date)->format('d/m/Y')) : 'N/A' }}
                                        </div>
                                        <div>বর্তমান পদে যোগদানের:
                                            {{ bn_date(\Carbon\Carbon::parse($info->joining_date)->format('d/m/Y')) }}
                                        </div>

                                    </td>
                                    <td>
                                        <div>জিপিএফ: {{ bn_num($info->gpf_account_number ?? 'N/A') }}</div>
                                        <div>ইনক্রিমেন্ট:{{ bn_num($info->gpf_type ?? '') }}</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            @if ($info->status != 0)
                                                {{-- এডিট বাটন: যখন স্ট্যাটাস ০ নয় --}}
                                                <button type="button"
                                                    class="btn btn-outline-success btn-sm rounded-circle edit-job-btn"
                                                    data-info="{{ json_encode($info) }}" style="width: 35px; height: 35px;"
                                                    title="এডিট">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                {{-- ডিলিট বাটন: যখন স্ট্যাটাস ০ নয় --}}
                                                <form action="{{ route('employee.job.basic.destroy', $info->id) }}"
                                                    method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-outline-danger btn-sm rounded-circle"
                                                        style="width: 35px; height: 35px;" title="ডিলিট">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                {{-- স্ট্যাটাস ০ হলে একটি লক আইকন বা ছোট ব্যাজ দেখাতে পারেন --}}
                                                <span class="badge bg-light text-muted border px-2 py-1 small"
                                                    title="অনুমোদিত তথ্য পরিবর্তন করা যাবে না">
                                                    <i class="bi bi-lock-fill"></i> অনুমোদিত
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">কোনো তথ্য নেই।</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info shadow-sm border-0 mb-4">
            <i class="bi bi-info-circle me-2"></i>কোনো তথ্য সংরক্ষিত নেই।
        </div>
    @endif

    <hr>

    {{-- ২. ইনপুট ফর্ম (Create/Edit Form) --}}
    <form action="{{ route('employee.job.basic.store') }}" method="POST" enctype="multipart/form-data" id="jobForm">
        @csrf
        <input type="hidden" name="id" id="job_id">

        <div class="card mb-5 shadow-sm" id="form-card">
            <div class="card-header fw-bold bg-white py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-info-circle me-2 text-primary"></i><span id="form-title">চাকরির মৌলিক তথ্য প্রদান
                        করুন</span></span>
                <button type="button" id="cancel-btn" class="btn btn-sm btn-outline-secondary d-none"
                    onclick="resetJobForm()">বাতিল</button>
            </div>

            <div class="card-body p-4">
                {{-- @if (isset($info) && $info->status == 0) --}}

                {{-- প্রারম্ভিক যোগদানের তথ্য --}}
                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">প্রারম্ভিক যোগদানের তথ্য</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">চাকুরিতে যোগদানের তারিখ</label>
                        <input type="date" name="joining_date" id="joining_date"
                            class="form-control @error('joining_date') is-invalid @enderror">
                        @error('joining_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">চাকুরিতে প্রথম যোগদানের পদ</label>
                        <select name="fr_stuff_designation_id" id="fr_stuff_designation_id" class="form-select" required>
                            <option value="" selected disabled>নির্বাচন করুন</option>
                            @foreach ($designations as $designation)
                                <option value="{{ $designation->id }}">{{ $designation->designation_name_bn }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">প্রথম পদের বেতন স্কেল (গ্রেড)</label>
                        <select name="fr_payscale_id" id="fr_payscale_id" class="form-select" required>
                            <option value="" selected disabled>গ্রেড নির্বাচন করুন</option>
                            @foreach ($payScales as $payScale)
                                <option value="{{ $payScale->id }}">{{ $payScale->grade }}তম গ্রেড</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">দপ্তরে যোগদানের তারিখ</label>
                        <input type="date" name="current_office_posting_date" id="current_office_posting_date"
                            class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">স্থায়ীকরণের তারিখ</label>
                        <input type="date" name="permanent_date" id="permanent_date" class="form-control">
                    </div>
                </div>

                {{-- @endif --}}
                {{-- বর্তমান পদের বিবরণ --}}
                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">বর্তমান পদের বিবরণ</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">বর্তমান পদের নাম</label>
                        <select name="cr_stuff_designation_id" id="cr_stuff_designation_id"
                            class="form-select @error('cr_stuff_designation_id') is-invalid @enderror">
                            <option value="" selected disabled>নির্বাচন করুন</option>
                            @foreach ($designations as $designation)
                                <option value="{{ $designation->id }}">{{ $designation->designation_name_bn }}
                                </option>
                            @endforeach
                        </select>
                        @error('cr_stuff_designation_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">বর্তমান বেতন গ্রেড</label>
                        <select name="cr_payscale_id" id="cr_payscale_id"
                            class="form-select @error('cr_payscale_id') is-invalid @enderror">
                            <option value="" selected disabled>গ্রেড নির্বাচন করুন</option>
                            @foreach ($payScales as $payScale)
                                <option value="{{ $payScale->id }}">{{ $payScale->grade }}তম গ্রেড</option>
                            @endforeach
                        </select>
                        @error('cr_payscale_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">বর্তমান পদে যোগদানের তারিখ</label>
                        <input type="date" name="current_post_joining_date" id="current_post_joining_date"
                            class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">শাখা/সেলের নাম</label>
                        <div class="dropdown">
                            <input type="hidden" name="cr_sections_id" id="cr_sections_id" required>
                            <button
                                class="btn btn-light border w-100 text-start d-flex justify-content-between align-items-center"
                                type="button" id="sectionDropdownBtn" data-bs-toggle="dropdown">
                                <span id="selectedSectionText">শাখা নির্বাচন করুন</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            <ul class="dropdown-menu w-100 shadow" id="sectionDropdownMenu">
                                @foreach ($sections as $subDivision)
                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item section-option" href="#"
                                            data-id="{{ $subDivision->id }}"
                                            data-name="{{ $subDivision->section_name_bn }}">
                                            {{ $subDivision->section_name_bn }}
                                        </a>
                                        @if ($subDivision->children->count() > 0)
                                            <ul class="submenu rounded shadow-sm list-unstyled">
                                                @foreach ($subDivision->children as $subSection)
                                                    <li class="dropdown-submenu">
                                                        <a class="dropdown-item section-option" href="#"
                                                            data-id="{{ $subSection->id }}"
                                                            data-name="{{ $subSection->section_name_bn }}">
                                                            {{ $subSection->section_name_bn }}
                                                        </a>
                                                        @if ($subSection->children->count() > 0)
                                                            <ul class="submenu rounded shadow-sm list-unstyled">
                                                                @foreach ($subSection->children as $section)
                                                                    <li><a class="dropdown-item section-option"
                                                                            href="#" data-id="{{ $section->id }}"
                                                                            data-name="{{ $section->section_name_bn }}">{{ $section->section_name_bn }}</a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                </div>

                {{-- দাপ্তরিক ও আর্থিক তথ্য --}}
                {{-- @if (isset($info) && $info->status != 0) --}}
                {{-- <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">দাপ্তরিক ও আর্থিক তথ্য</h6>
                <div class="row g-3 mb-4"> --}}


                {{-- @endif --}}
                {{-- <div class="col-md-6">
                        <label class="form-label fw-semibold">সার্ভিস বুক ফাইল (স্ক্যান কপি)</label>
                        <input type="file" name="service_book_file" id="service_book_file" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted" id="file-preview-text"></small>
                    </div> --}}
                {{-- @if (isset($designations) && $designations->status != 0) --}}
                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">ভবিষ্য তহবিল সংক্রান্ত তথ্য</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">GPF হিসাব নম্বর</label>
                        <input type="text" name="gpf_account_number" id="gpf_account_number" class="form-control"
                            placeholder="যেমন: ১২৩৪৫">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold d-block">ভবিষ্য তহবিলের প্রকৃতি</label>
                        <div class="p-2 border rounded bg-light">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gpf_type" id="increment"
                                    value="ইনক্রিমেন্টসহ">
                                <label class="form-check-label" for="increment">ইনক্রিমেন্টসহ</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gpf_type" id="other_gpf"
                                    value="ইনক্রিমেন্ট ব্যতীত">
                                <label class="form-check-label" for="other_gpf">ইনক্রিমেন্ট ব্যতীত</label>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- @endif --}}
            </div>



            <div class="mt-4 border-top pt-3 text-end">
                <button type="submit" class="btn btn-primary px-3 shadow-sm" id="submit-btn">
                    সংরক্ষণ
                </button>
            </div>
        </div>

        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ১. এডিট বাটন লজিক
            document.querySelectorAll('.edit-job-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const info = JSON.parse(this.dataset.info);

                    // ভ্যালু সেট করা
                    document.getElementById('job_id').value = info.id;
                    document.getElementById('joining_date').value = formatDate(info.joining_date);
                    document.getElementById('current_post_joining_date').value = formatDate(info
                        .current_post_joining_date);
                    document.getElementById('current_office_posting_date').value = formatDate(info
                        .current_office_posting_date);
                    document.getElementById('permanent_date').value = formatDate(info
                        .permanent_date);
                    document.getElementById('fr_stuff_designation_id').value = info
                        .fr_stuff_designation_id;
                    document.getElementById('fr_payscale_id').value = info.fr_payscale_id;
                    document.getElementById('cr_stuff_designation_id').value = info
                        .cr_stuff_designation_id;
                    document.getElementById('cr_payscale_id').value = info.cr_payscale_id;
                    document.getElementById('current_post_joining_date').value = formatDate(info
                        .current_post_joining_date);
                    document.getElementById('current_office_posting_date').value = formatDate(info
                        .current_office_posting_date);
                    document.getElementById('permanent_date').value = formatDate(info
                        .permanent_date);
                    document.getElementById('gpf_account_number').value = info.gpf_account_number ||
                        '';
                    document.getElementById('cr_sections_id').value = info.cr_sections_id;
                    document.getElementById('selectedSectionText').textContent = info
                        .current_section ? info.current_section.section_name_bn : 'নির্বাচন করুন';

                    // রেডিও বাটন সেট
                    if (info.gpf_type) {
                        const radio = document.querySelector(
                            `input[name="gpf_type"][value="${info.gpf_type}"]`);
                        if (radio) radio.checked = true;
                    }

                    // ফাইল প্রিভিউ টেক্সট
                    if (info.service_book_file) {
                        document.getElementById('file-preview-text').innerHTML =
                            `বর্তমান ফাইল: <a href="/storage/${info.service_book_file}" target="_blank">দেখুন</a>`;
                    }

                    // UI আপডেট
                    document.getElementById('form-title').innerText = "তথ্য সংশোধন (Update Mode)";
                    document.getElementById('submit-btn').innerHTML =
                        '<i class="bi bi-arrow-repeat me-2"></i>আপডেট করুন';
                    document.getElementById('cancel-btn').classList.remove('d-none');
                    document.getElementById('form-card').scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });

            // ২. সেকশন সিলেকশন (ডাইনামিক ড্রপডাউন)
            document.querySelectorAll('.section-option').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const id = this.dataset.id;
                    const name = this.dataset.name;

                    if (id) {
                        document.getElementById('cr_sections_id').value = id;
                        document.getElementById('selectedSectionText').textContent = name;

                        // ড্রপডাউন বন্ধ করা
                        const dropdown = bootstrap.Dropdown.getInstance(document.getElementById(
                            'sectionDropdownBtn'));
                        if (dropdown) dropdown.hide();
                    }
                });
            });

            // তারিখ ফরম্যাট করার ফাংশন (YYYY-MM-DD)
            function formatDate(dateStr) {
                if (!dateStr) return '';

                // যদি ডেটাবেস থেকে আসা তারিখ অবজেক্ট বা স্ট্রিং হয়
                // এটি শুধু প্রথম ১০টি ক্যারেক্টার (YYYY-MM-DD) কেটে নেবে
                return dateStr.substring(0, 10);
            }
        });

        function resetJobForm() {
            document.getElementById('jobForm').reset();
            document.getElementById('job_id').value = '';
            document.getElementById('selectedSectionText').textContent = 'শাখা নির্বাচন করুন';
            document.getElementById('form-title').innerText = "চাকরির মৌলিক তথ্য প্রদান করুন";
            document.getElementById('submit-btn').innerHTML = '<i class="bi bi-check-circle me-2"></i>সংরক্ষণ করুন';
            document.getElementById('cancel-btn').classList.add('d-none');
            document.getElementById('file-preview-text').innerHTML = '';
        }
    </script>
@endsection
