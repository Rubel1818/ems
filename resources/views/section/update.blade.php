@extends('admin.layout')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                {{-- ব্যাক বাটন --}}
                <div class="mb-3">
                    <a href="{{ route('sections.index') }}" class="text-decoration-none text-muted small">
                        <i class="bi bi-arrow-left me-1"></i> তালিকায় ফিরে যান
                    </a>
                </div>
                {{-- সাকসেস মেসেজ --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                <i class="bi bi-pencil-square text-primary fs-5"></i>
                            </div>
                            <h5 class="mb-0 fw-bold text-dark">সেকশন তথ্য সম্পাদন করুন</h5>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('sections.update', $section->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- সেকশন নাম (বাংলা) --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary">সেকশন নাম (বাংলা)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i
                                            class="bi bi-alphabet-uppercase"></i></span>
                                    <input type="text" name="section_name_bn" value="{{ $section->section_name_bn }}"
                                        class="form-control bg-light border-0 py-2 shadow-none focus-ring" required>
                                </div>
                            </div>

                            {{-- সেকশন নাম (English) --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary">সেকশন নাম (English)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-translate"></i></span>
                                    <input type="text" name="section_name_en" value="{{ $section->section_name_en }}"
                                        class="form-control bg-light border-0 py-2 shadow-none focus-ring" required>
                                </div>
                            </div>

                            {{-- প্যারেন্ট সেকশন --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary">প্যারেন্ট সেকশন</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-diagram-3"></i></span>
                                    <select name="parent_id"
                                        class="form-select bg-light border-0 py-2 shadow-none focus-ring">
                                        <option value="">কোনটি নয় (রুট লেভেল)</option>
                                        @php
                                            function displayOptionsUpdate(
                                                $sections,
                                                $depth = 0,
                                                $currentId,
                                                $selectedParent,
                                            ) {
                                                foreach ($sections as $sec) {
                                                    if ($sec->id != $currentId) {
                                                        $indent = str_repeat('&nbsp;', $depth * 4);
                                                        $selected = $sec->id == $selectedParent ? 'selected' : '';
                                                        echo "<option value=\"{$sec->id}\" {$selected}>{$indent}{$sec->section_name_bn}</option>";
                                                        if ($sec->children && $sec->children->count() > 0) {
                                                            displayOptionsUpdate(
                                                                $sec->children,
                                                                $depth + 1,
                                                                $currentId,
                                                                $selectedParent,
                                                            );
                                                        }
                                                    }
                                                }
                                            }
                                            displayOptionsUpdate($sectionsTree, 0, $section->id, $section->parent_id);
                                        @endphp
                                    </select>
                                </div>
                            </div>

                            {{-- অ্যাকশন বাটন --}}
                            <div class="d-grid gap-2 mt-5">
                                <button type="submit" class="btn btn-primary py-2 rounded-3 fw-bold shadow-sm">
                                    <i class="bi bi-arrow-repeat me-2"></i> তথ্য আপডেট করুন
                                </button>
                                <a href="{{ route('sections.index') }}" class="btn btn-light py-2 rounded-3 text-secondary">
                                    বাতিল করুন
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- ফুটার নোট --}}
                <p class="text-center text-muted small mt-4">
                    <i class="bi bi-info-circle me-1"></i> নাম পরিবর্তনের পর সকল ইউজার প্যানেলে এটি আপডেট হয়ে যাবে।
                </p>
            </div>
        </div>
    </div>

    <style>
        /* ফোকাস করলে বর্ডার এবং শ্যাডো এফেক্ট */
        .container {
            font-family: 'Nikosh', sans-serif;
        }

        .form-control:focus {
            background-color: #fff !important;
            border: 1px solid #0d6efd !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1) !important;
            font-family: 'Nikosh', sans-serif;
        }

        .card {
            transition: transform 0.3s ease;
        }

        .input-group-text {
            color: #6c757d;
        }
    </style>
@endsection
