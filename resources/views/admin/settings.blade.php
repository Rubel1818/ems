@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <div class="container py-1" style="font-family: 'Nikosh', sans-serif;">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">

                <div class="mb-4 text-center">
                    <h2 class="fw-bold text-dark">সিস্টেম সেটিংস</h2>
                    <p class="text-muted">আবেদন গ্রহণের নির্দিষ্ট সময়সীমা এখান থেকে নিয়ন্ত্রণ করুন</p>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body p-4 p-lg-5">

                        @if (session('success'))
                            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div>{{ session('success') }}</div>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.settings.update') }}" method="POST">
                            @csrf

                            <div class="row g-4">
                                <div class="col-sm-6">
                                    <label class="form-label text-secondary small fw-bold">শুরুর তারিখ ও সময়</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-calendar-event text-success"></i></span>
                                        <input type="datetime-local" name="submission_start"
                                            class="form-control border-start-0 ps-0"
                                            value="{{ $siteSettings?->submission_start ? \Carbon\Carbon::parse($siteSettings->submission_start)->format('Y-m-d\TH:i') : '' }}"
                                            required>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <label class="form-label text-secondary small fw-bold">শেষ তারিখ ও সময়</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-calendar-x text-danger"></i></span>
                                        <input type="datetime-local" name="submission_end"
                                            class="form-control border-start-0 ps-0"
                                            value="{{ $siteSettings?->submission_end ? \Carbon\Carbon::parse($siteSettings->submission_end)->format('Y-m-d\TH:i') : '' }}"
                                            required>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="p-3 rounded-3 bg-light border d-flex align-items-center">
                                        @php
                                            $isOpen = false;
                                            if ($siteSettings?->submission_start && $siteSettings?->submission_end) {
                                                $isOpen = now()->between(
                                                    $siteSettings->submission_start,
                                                    $siteSettings->submission_end,
                                                );
                                            }
                                        @endphp

                                        <div class="status-indicator me-3">
                                            <span class="dot {{ $isOpen ? 'bg-success' : 'bg-danger' }}"></span>
                                        </div>

                                        <div>
                                            <small class="text-muted d-block" style="line-height: 1;">সিস্টেম
                                                স্ট্যাটাস</small>
                                            <span class="fw-bold {{ $isOpen ? 'text-success' : 'text-danger' }}">
                                                @if (!$siteSettings)
                                                    সময়সীমা সেট করা হয়নি
                                                @else
                                                    {{ $isOpen ? 'বর্তমানে উইন্ডো খোলা আছে' : 'বর্তমানে উইন্ডো বন্ধ আছে' }}
                                                @endif
                                            </span>
                                        </div>

                                        <div class="ms-auto">
                                            <i
                                                class="bi {{ $isOpen ? 'bi-unlock-fill text-success' : 'bi-lock-fill text-danger' }} fs-4"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 text-center mt-5">
                                    <button type="submit" class="btn btn-dark btn-lg px-5 rounded-3 shadow-sm w-100">
                                        <i class="bi bi-check2-circle me-2"></i> তথ্য সংরক্ষণ করুন
                                    </button>
                                    <p class="text-muted small mt-3"><i class="bi bi-info-circle me-1"></i> সংরক্ষণের সাথে
                                        সাথেই ইউজারের ড্যাশবোর্ড আপডেট হয়ে যাবে</p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
            background-color: #fff;
        }

        .input-group-text {
            border-color: #dee2e6;
        }

        .dot {
            height: 12px;
            width: 12px;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(0, 0, 0, 0.2);
            }

            70% {
                transform: scale(1);
                box-shadow: 0 0 0 6px rgba(0, 0, 0, 0);
            }

            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(0, 0, 0, 0);
            }
        }

        .bg-success {
            box-shadow: 0 0 0 rgba(40, 167, 69, 0.4);
            animation-name: pulse-success;
        }

        @keyframes pulse-success {
            0% {
                box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
            }
        }
    </style>
@endsection
