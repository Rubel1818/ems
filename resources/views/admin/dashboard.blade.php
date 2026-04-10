@extends('user.createForm.layout')

@section('content')
    <style>
        /* ড্যাশবোর্ড কাস্টম স্টাইল */
        .stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .card-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 3rem;
            opacity: 0.2;
        }

        .gradient-blue {
            background: linear-gradient(45deg, #1e3c72, #2a5298);
        }

        .gradient-red {
            background: linear-gradient(45deg, #cb2d3e, #ef473a);
        }

        .gradient-green {
            background: linear-gradient(45deg, #11998e, #38ef7d);
        }

        .gradient-purple {
            background: linear-gradient(45deg, #6a11cb, #2575fc);
        }

        .table thead th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .progress {
            background-color: #e9ecef;
            border-radius: 10px;
        }

        .blood-box {
            background: #fdfdfd;
            border-left: 4px solid #dc3545;
            transition: all 0.3s;
        }

        .blood-box:hover {
            background: #fff5f5;
            border-left-width: 8px;
        }
    </style>

    <div class="container-fluid py-4">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary p-2 rounded-3 me-3 text-white">
                <i class="bi bi-speedometer2 fs-4"></i>
            </div>
            <h3 class="fw-bold m-0">অ্যাডমিন ড্যাশবোর্ড</h3>
        </div>

        {{-- উপরের ৪টি প্রধান কার্ড --}}
        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card shadow border-0 text-white gradient-blue h-100 position-relative">
                    <div class="card-body py-4">
                        <h6 class="text-uppercase fw-bold opacity-8">মোট কর্মচারী</h6>
                        <h2 class="display-6 fw-bold mb-0">{{ bn_num($totalEmployees) }} জন</h2>
                        <p class="mb-0 mt-2"><small><i class="bi bi-person-check-fill"></i> অনুমোদিত ডাটা</small></p>
                        <i class="bi bi-people card-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card shadow border-0 text-white gradient-red h-100 position-relative">
                    <div class="card-body py-4">
                        <h6 class="text-uppercase fw-bold opacity-8">আগামী মাসে PRL</h6>
                        <h2 class="display-6 fw-bold mb-0">{{ bn_num($nextMonthPRL) }}</h2>
                        <p class="mb-0 mt-2"><small><i class="bi bi-calendar-event"></i> অবসর প্রস্তুতিমূলক ছুটি</small></p>
                        <i class="bi bi-briefcase card-icon"></i>
                    </div>
                </div>
            </div>

            {{-- আপনি চাইলে আরও কার্ড এখানে যোগ করতে পারেন --}}
        </div>

        <div class="row mt-2">
            {{-- গ্রেড ভিত্তিক জনবল --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow border-0 h-100 rounded-4">
                    <div class="card-header bg-white py-3 border-0 d-flex align-items-center">
                        <i class="bi bi-bar-chart-steps text-primary me-2"></i>
                        <h5 class="fw-bold mb-0">গ্রেড ভিত্তিক জনবল (১০-২০তম)</h5>
                    </div>
                    <div class="card-body">
                        @foreach ($gradeStats as $grade)
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-semibold text-secondary">গ্রেড-{{ bn_num($grade->grade) }}</span>
                                    <span class="badge bg-light text-dark shadow-sm">{{ bn_num($grade->count) }} জন</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar gradient-blue" role="progressbar"
                                        style="width: {{ $totalEmployees > 0 ? ($grade->count / $totalEmployees) * 100 : 0 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- শাখা ভিত্তিক জনবল --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow border-0 h-100 rounded-4">
                    <div class="card-header bg-white py-3 border-0 d-flex align-items-center">
                        <i class="bi bi-diagram-3 text-primary me-2"></i>
                        <h5 class="fw-bold mb-0">শাখা অনুযায়ী জনবল</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">শাখার নাম</th>
                                        <th class="text-center">জনবল</th>
                                        {{-- <th class="text-center">শতাংশ</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sectionStats as $section)
                                        <tr>
                                            <td class="ps-4 fw-medium text-dark">
                                                {{ $section->section_name ?? 'অনির্ধারিত' }}</td>
                                            <td class="text-center fw-bold text-primary">{{ bn_num($section->count) }}জন
                                            </td>
                                            {{-- <td class="text-center text-muted" style="font-size: 0.85rem;">
                                                {{ round(($section->count / max($totalEmployees, 1)) * 100, 1) }}%
                                            </td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- শীর্ষ ৫ জেলা --}}
            <div class="col-lg-4 mb-4">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-header bg-white py-3 border-0 d-flex align-items-center">
                        <i class="bi bi-geo-alt text-danger me-2"></i>
                        <h5 class="fw-bold mb-0">শীর্ষ ৫ জেলা</h5>
                    </div>
                    <div class="card-body pt-0">
                        <ul class="list-group list-group-flush">
                            @foreach ($districtStats as $index => $dist)
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 border-bottom-dashed">
                                    <div class="d-flex align-items-center">
                                        <span
                                            class="badge bg-soft-primary text-primary me-3">{{ bn_num($index + 1) }}</span>
                                        <span class="fw-medium text-secondary">{{ $dist->district_name }}</span>
                                    </div>
                                    <span
                                        class="badge rounded-pill bg-info text-dark fw-bold px-3">{{ bn_num($dist->count) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            {{-- রক্তের গ্রুপ --}}
            <div class="col-lg-8 mb-4">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-header bg-white py-3 border-0 d-flex align-items-center">
                        <i class="bi bi-droplet-fill text-danger me-2"></i>
                        <h5 class="fw-bold mb-0">রক্তের গ্রুপ অনুযায়ী পরিসংখ্যান</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($bloodGroupStats as $bg)
                                <div class="col-6 col-md-3">
                                    <div class="blood-box p-3 text-center rounded-3 shadow-sm h-100">
                                        <h3 class="text-danger fw-bold mb-0">{{ $bg->blood_group }}</h3>
                                        <p class="text-muted small mb-0">{{ $bg->count }} জন</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
