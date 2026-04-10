@extends('user.createForm.layout')

@section('content')
    <div class="container py-1">
        {{-- সাকসেস মেসেজ --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div><strong>সফল হয়েছে!</strong> {{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ইনপুট কার্ড --}}
        <div class="card shadow-sm border-0 rounded-3 mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">বেতন গ্রেড ও স্কেল নির্বাচন করুন</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('pay-scales.store') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        {{-- গ্রেড নির্বাচন --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">গ্রেড (Grade)</label>
                            <select name="grade" id="grade_select" class="form-select border-0 bg-light py-2">
                                <option value="" selected disabled>গ্রেড বেছে নিন</option>
                                <option value="10">১০ম গ্রেড</option>
                                <option value="11">১১তম গ্রেড</option>
                                <option value="12">১২তম গ্রেড</option>
                                <option value="13">১৩তম গ্রেড</option>
                                <option value="14">১৪তম গ্রেড</option>
                                <option value="15">১৫তম গ্রেড</option>
                                <option value="16">১৬তম গ্রেড</option>
                                <option value="17">১৭তম গ্রেড</option>
                                <option value="18">১৮তম গ্রেড</option>
                                <option value="19">১৯তম গ্রেড</option>
                                <option value="20">২০তম গ্রেড</option>
                            </select>
                        </div>

                        {{-- মূল বেতন স্কেল --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">মূল বেতন স্কেল (টাকা)</label>
                            <select name="basic" id="pay_scale" class="form-select border-0 bg-light py-2">
                                <option value="" selected disabled>স্কেল বেছে নিন</option>
                                <option value="16000">১৬,০০০ (১০ম)</option>
                                <option value="12500">১২,৫০০ (১১তম)</option>
                                <option value="11300">১১,৩০০ (১২তম)</option>
                                <option value="11000">১১,০০০ (১৩তম)</option>
                                <option value="10200">১০,২০০ (১৪তম)</option>
                                <option value="9700">৯,৭০০ (১৫তম)</option>
                                <option value="9300">৯,৩০০ (১৬তম)</option>
                                <option value="9000">৯,০০০ (১৭তম)</option>
                                <option value="8800">৮,৮০০ (১৮তম)</option>
                                <option value="8500">৮,৫০০ (১৯তম)</option>
                                <option value="8250">৮,২৫০ (২০তম)</option>
                            </select>
                        </div>

                        {{-- শুরুর বেতন --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">শুরুর বেতন (টাকা)</label>
                            <select name="start_salary" class="form-select border-0 bg-light py-2">
                                <option value="" selected disabled>বেতন বেছে নিন</option>
                                <option value="16000">১৬,০০০</option>
                                <option value="12500">১২,৫০০</option>
                                <option value="11300">১১,৩০০</option>
                                <option value="11000">১১,০০০</option>
                                <option value="10200">১০,২০০</option>
                                <option value="9700">৯,৭০০</option>
                                <option value="9300">৯,৩০০</option>
                                <option value="9000">৯,০০০</option>
                                <option value="8800">৮,৮০০</option>
                                <option value="8500">৮,৫০০</option>
                                <option value="8250">৮,২৫০</option>
                            </select>
                        </div>

                        {{-- সর্বোচ্চ বেতন --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">সর্বোচ্চ বেতন (টাকা)</label>
                            <select name="end_salary" class="form-select border-0 bg-light py-2">
                                <option value="" selected disabled>সর্বোচ্চ সীমা বেছে নিন</option>
                                <option value="38640">৩৮,৬৪০</option>
                                <option value="30230">৩০,২৩০</option>
                                <option value="27300">২৭,৩০০</option>
                                <option value="26590">২৬,৫৯০</option>
                                <option value="24680">২৪,৬৮০</option>
                                <option value="23490">২৩,৪৯০</option>
                                <option value="22490">২২,৪৯০</option>
                                <option value="21800">২১,৮০০</option>
                                <option value="21310">২১,৩১০</option>
                                <option value="20570">২০,৫৭০</option>
                                <option value="20010">২০,০১০</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-5 text-end">
                        <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm py-2">
                            <i class="bi bi-save me-2"></i>তথ্য জমা দিন
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ডাটা টেবিল (Edit/Delete এর জন্য) --}}
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">সংরক্ষিত পে-স্কেল তালিকা</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3">গ্রেড</th>
                                <th class="py-3">মূল বেতন</th>
                                <th class="py-3">শুরুর বেতন</th>
                                <th class="py-3">সর্বোচ্চ বেতন</th>
                                <th class="px-4 py-3 text-center">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payScales as $item)
                                <tr>
                                    <td class="px-4 py-3 fw-bold">{{ $item->grade }}তম</td>
                                    <td>{{ number_format($item->basic) }}</td>
                                    <td>{{ number_format($item->start_salary) }}</td>
                                    <td>{{ number_format($item->end_salary) }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- Edit Button --}}
                                            <a href="{{ route('pay-scales.edit', $item->id) }}"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                <i class="bi bi-pencil-square me-1"></i> এডিট
                                            </a>

                                            {{-- Delete Button --}}
                                            <form action="{{ route('pay-scales.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এটি মুছে ফেলতে চান?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                    <i class="bi bi-trash me-1"></i> ডিলিট
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .container {
            font-family: 'Nikosh', sans-serif;
        }

        .form-select:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
            border: 1px solid #0d6efd !important;
            font-family: 'Nikosh', sans-serif;
        }

        .table thead th {
            font-size: 0.9rem;
            color: #6c757d;
            font-family: 'Nikosh', sans-serif;
        }

        .btn-sm {
            font-size: 0.85rem;
        }
    </style>
@endsection
