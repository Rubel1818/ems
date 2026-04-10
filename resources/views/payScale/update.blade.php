@extends('admin.layout')

@section('content')
    <div class="container py-5">
        {{-- সাকসেস মেসেজ --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>পে-স্কেল আপডেট করুন
                </h5>
            </div>

            <div class="card-body p-4">
                <form method="POST" action="/pay-scales/{{ $payScale->id }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        {{-- শুরুর বেতন --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">শুরুর বেতন (Start Salary)</label>
                            <input type="number" name="start_salary" value="{{ $payScale->start_salary }}"
                                class="form-control bg-light border-0 py-2 shadow-none" placeholder="টাকা">
                        </div>

                        {{-- সর্বোচ্চ বেতন --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">সর্বোচ্চ বেতন (End Salary)</label>
                            <input type="number" name="end_salary" value="{{ $payScale->end_salary }}"
                                class="form-control bg-light border-0 py-2 shadow-none" placeholder="টাকা">
                        </div>

                        {{-- নতুন বেসিক ফিল্ড --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-primary">মূল বেতন (Basic)</label>
                            <input type="number" name="basic" value="{{ $payScale->basic }}"
                                class="form-control bg-light border-0 py-2 shadow-none border-start border-3 border-primary"
                                placeholder="মূল বেতন টাকা">
                        </div>
                    </div>

                    <div class="mt-5 text-end">
                        <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm">
                            <i class="bi bi-arrow-repeat me-2"></i>তথ্য আপডেট করুন
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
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
            border-radius: 15px;
        }
    </style>
@endsection
