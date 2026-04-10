@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Nikosh', sans-serif;
            background-color: #f8f9fa;
        }

        .search-card {
            border-radius: 10px;
            border: none;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #555;
        }

        .table thead {
            background-color: #007bff;
            color: white;
        }

        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1px solid #dee2e6 !important;
        }
    </style>

    <div class="container-fluid py-4">
        {{-- সার্চ ফিল্টার কার্ড --}}
        <div class="card shadow-sm search-card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-search me-2"></i>প্রতিবেদন</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('report.search') }}">
                    <div class="row g-3">
                        {{-- পদের নাম (সিলেক্ট বক্স) --}}
                        <div class="col-md-3">
                            <label class="form-label">পদের নাম</label>
                            <select name="post_name" class="form-control select2">
                                <option value="">পদবি নির্বাচন করুন</option>
                                @foreach ($designations ?? [] as $designation)
                                    <option value="{{ $designation->designation_name_bn }}"
                                        {{ request('post_name') == $designation->designation_name_bn ? 'selected' : '' }}>
                                        {{ $designation->designation_name_bn }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- গ্রেড --}}
                        <div class="col-md-3">
                            <label class="form-label">গ্রেড</label>
                            <select name="grade" class="form-control">
                                <option value="">গ্রেড নির্বাচন করুন</option>
                                @for ($i = 10; $i <= 20; $i++)
                                    <option value="{{ $i }}" {{ request('grade') == $i ? 'selected' : '' }}>
                                        গ্রেড-{{ $i }}</option>
                                @endfor
                            </select>
                        </div>

                        {{-- জেলা --}}
                        <div class="col-md-3">
                            <label class="form-label">জেলা</label>
                            <select name="district_id" id="district" class="form-control select2">
                                <option value="">জেলা নির্বাচন করুন</option>
                                @foreach ($districts ?? [] as $d)
                                    <option value="{{ $d->id }}"
                                        {{ request('district_id') == $d->id ? 'selected' : '' }}>
                                        {{ $d->district_name_bn ?? $d->district_name_bn }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- উপজেলা --}}
                        <div class="col-md-3">
                            <label class="form-label">উপজেলা</label>
                            <select name="upazila_id" id="upazila" class="form-control select2">
                                <option value="">প্রথমে জেলা সিলেক্ট করুন</option>
                            </select>
                        </div>

                        {{-- NID --}}
                        <div class="col-md-3">
                            <label class="form-label">NID নম্বর</label>
                            <input type="text" name="nid" value="{{ request('nid') }}" placeholder="NID"
                                class="form-control">
                        </div>

                        {{-- বৈবাহিক অবস্থা --}}
                        <div class="col-md-3">
                            <label class="form-label">বৈবাহিক অবস্থা</label>
                            <select name="marital_status" class="form-control">
                                <option value="">সবগুলো</option>
                                <option value="married" {{ request('marital_status') == 'married' ? 'selected' : '' }}>
                                    বিবাহিত</option>
                                <option value="unmarried" {{ request('marital_status') == 'unmarried' ? 'selected' : '' }}>
                                    অবিবাহিত</option>
                            </select>
                        </div>

                        {{-- PRL তারিখ --}}
                        <div class="col-md-3">
                            <label class="form-label">PRL তারিখ</label>
                            <input type="date" name="prl_date" value="{{ request('prl_date') }}" class="form-control">
                        </div>

                        {{-- রক্তের গ্রুপ --}}
                        <div class="col-md-3">
                            <label class="form-label">রক্তের গ্রুপ</label>
                            <select name="blood_group" class="form-control">
                                <option value="">সবগুলো</option>
                                @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                    <option value="{{ $bg }}"
                                        {{ request('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-funnel me-1"></i> ফিল্টার
                            করুন</button>
                        <a href="{{ route('report.index') }}" class="btn btn-outline-secondary px-4">রিসেট</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- রেজাল্ট টেবিল --}}
        @if (isset($users))
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">নাম</th>
                                    <th>পদবি ও গ্রেড</th>
                                    <th>ঠিকানা (জেলা ও উপজেলা)</th>
                                    <th>NID</th>
                                    <th class="text-center">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="ps-3 fw-bold">{{ $user->name_ban ?? $user->name }}</td>
                                        <td>
                                            <span
                                                class="d-block">{{ $user->jobInfo->currentStuffDesignation->designation_name_bn ?? 'পদবি নেই' }}</span>
                                            <small class="text-muted">গ্রেড:
                                                {{ $user->payscale->currentPayScale->grade ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            {{ $user->presentAddress->district->district_name_bn ?? '' }},
                                            {{ $user->presentAddress->upazila->name_bn ?? '' }}
                                        </td>
                                        <td>{{ $user->nid ?? 'N/A' }}</td>
                                        <td class="text-center">
                                            <a href="#" class="btn btn-sm btn-outline-info">বিস্তারিত</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">কোনো তথ্য পাওয়া যায়নি।</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($users->hasPages())
                    <div class="card-footer bg-white">
                        {{ $users->appends(request()->input())->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                width: '100%'
            });

            // জেলা অনুযায়ী উপজেলা লোড (AJAX)
            $('#district').on('change', function() {
                var districtId = $(this).val();
                var upazilaSelect = $('#upazila');
                upazilaSelect.empty().append('<option value="">লোড হচ্ছে...</option>');

                if (districtId) {
                    $.ajax({
                        url: '/get-upazilas/' + districtId,
                        type: 'GET',
                        success: function(data) {
                            upazilaSelect.empty().append(
                                '<option value="">উপজেলা নির্বাচন করুন</option>');
                            $.each(data, function(key, value) {
                                upazilaSelect.append('<option value="' + value.id +
                                    '">' + (value.name_bn || value
                                        .upazila_name_bn) + '</option>');
                            });
                        }
                    });
                }
            });
        });
    </script>
@endsection
