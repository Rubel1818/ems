@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Nikosh', sans-serif;
        }

        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
        }

        .card-header {
            background-color: #f8f9fa;
        }
    </style>

    <h6 class="mb-3 text-secondary"><i class="bi bi-card-checklist me-2"></i>বর্তমান ঠিকানা</h6>
    {{-- @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <h6 class="mb-0 fw-bold">অনুগ্রহ করে নিচের ভুলগুলো সংশোধন করুন:</h6>
            </div>
            <ul class="mt-2 mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif --}}

    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-3">
            <i class="bi bi-x-circle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif
    @if ($presentAddress->count() > 0)
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="presentAddressTable">
                        <thead class="table-light">
                            <tr>
                                <th>ঠিকানা</th>
                                <th>জেলা</th>
                                <th>উপজেলা</th>
                                <th class="text-center">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($presentAddress as $item)
                                <tr>
                                    <td class="text-dark">{{ $item->address_bn ?? 'ঠিকানা নেই' }}</td>
                                    <td class="text-dark">{{ $item->district->district_name_bn ?? 'ঠিকানা নেই' }}</td>
                                    <td class="text-dark">{{ $item->upazilas->name_bn ?? 'ঠিকানা নেই' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- যদি স্ট্যাটাস ০ না হয় (অর্থাৎ এডিট করার অনুমতি আছে) --}}
                                            @if ($item->status != 0)
                                                {{-- এডিট বাটন --}}
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-success rounded-circle edit-btn"
                                                    title="এডিট" data-id="{{ $item->id }}"
                                                    data-address_bn="{{ $item->address_bn }}"
                                                    data-address_en="{{ $item->address_en }}"
                                                    data-district_id="{{ $item->district_id }}"
                                                    data-upazila_id="{{ $item->upazila_id }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                {{-- ডিলিট বাটন --}}
                                                <form action="{{ route('stuff.present.address.delete', $item->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger rounded-circle" title="মুছুন"
                                                        onclick="return confirm('আপনি কি নিশ্চিত?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                {{-- বাটন না থাকলে ইউজারকে বোঝানোর জন্য একটি ছোট লক আইকন দেখানো যেতে পারে --}}
                                                <span class="badge bg-light text-muted border px-2 py-1 small">
                                                    <i class="bi bi-lock-fill"></i> অনুমোদিত
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="bi bi-exclamation-circle me-2"></i>কোনো তথ্য পাওয়া যায়নি।
                                    </td>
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
    <div class="hr my-4"></div>

    {{-- ডাইনামিক ফরম: আইডি 'addressForm' যোগ করা হয়েছে --}}
    <form action="{{ route('stuff.present.address.update') }}" method="POST" id="addressForm">
        @csrf
        @if (isset($item) && $item->id)
            @method('PUT')
        @endif
        <input type="hidden" name="address_id" id="address_id"> {{-- এডিট মোডের জন্য হিডেন আইডি --}}

        <div class="card shadow-sm">
            <div class="card-header fw-bold text-primary">
                <i class="bi bi-geo-alt me-2"></i><span id="form-title">বর্তমান ঠিকানার তথ্য দিন</span>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold @error('address_bn') is-invalid @enderror">গ্রাম, রাস্তা, ডাকঘর
                            (বাংলা)</label>
                        <textarea name="address_bn" id="address_bn" class="form-control @error('address_bn') is-invalid @enderror"
                            rows="2" placeholder="বাংলায় লিখুন..." required></textarea>
                        @error('address_bn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Village, Road, Post Office (English)</label>
                        <textarea name="address_en" id="address_en" class="form-control" rows="2" placeholder="Write in English..."
                            required></textarea>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">জেলা</label>
                        <select name="district_id" id="district" class="form-select select2-search" required>
                            <option value="">জেলা নির্বাচন করুন</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}">{{ $district->district_name_bn }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">উপজেলা</label>
                        <select name="upazila_id" id="upazila" class="form-select select2-search" required>
                            <option value="">প্রথমে জেলা নির্বাচন করুন</option>
                        </select>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" id="resetBtn" class="btn btn-secondary px-4 d-none">বাতিল</button>
                    <button type="submit" class="btn btn-primary px-4" id="submitBtn">সংরক্ষণ</button>
                </div>
            </div>
        </div>
    </form>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Select2 ইনিশিয়ালাইজেশন
            $('.select2-search').select2({
                width: '100%',
                placeholder: "খুঁজুন..."
            });

            // উপজেলা লোড করার ফাংশন
            function loadUpazilas(districtId, selectedUpazilaId = null) {
                var upazilaSelect = $('#upazila');
                upazilaSelect.empty().append('<option value="">লোড হচ্ছে...</option>').trigger('change');

                if (districtId) {
                    $.ajax({
                        url: '/get-upazilas/' + districtId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            upazilaSelect.empty().append(
                                '<option value="">উপজেলা নির্বাচন করুন</option>');
                            $.each(data, function(key, value) {
                                var isSelected = (value.id == selectedUpazilaId) ? 'selected' :
                                    '';
                                upazilaSelect.append('<option value="' + value.id + '" ' +
                                    isSelected + '>' + (value.name_bn || "নাম নেই") +
                                    '</option>');
                            });
                            upazilaSelect.trigger('change');
                        }
                    });
                }
            }

            // জেলা পরিবর্তন হলে উপজেলা লোড
            $('#district').on('change', function() {
                loadUpazilas($(this).val());
            });

            // এডিট বাটনে ক্লিক করলে ফরম ফিলাপ হবে
            $('.edit-btn').on('click', function() {
                const data = $(this).data();

                $('#address_id').val(data.id);
                $('#address_bn').val(data.address_bn);
                $('#address_en').val(data.address_en);
                $('#district').val(data.district_id).trigger('change');

                // উপজেলা লোড করার সময় এডিট ভ্যালু পাস করা
                loadUpazilas(data.district_id, data.upazila_id);

                // UI পরিবর্তন
                $('#form-title').text('তথ্য আপডেট করুন');
                $('#submitBtn').text('আপডেট করুন').removeClass('btn-primary').addClass('btn-success');
                $('#resetBtn').removeClass('d-none');

                // স্ক্রল করে ফরমে নিয়ে যাবে
                $('html, body').animate({
                    scrollTop: $("#addressForm").offset().top - 100
                }, 200);
            });

            // রিসেট/বাতিল বাটন
            $('#resetBtn').on('click', function() {
                $('#addressForm')[0].reset();
                $('#address_id').val('');
                $('#district').val('').trigger('change');
                $('#upazila').empty().append('<option value="">প্রথমে জেলা নির্বাচন করুন</option>').trigger(
                    'change');

                $('#form-title').text('বর্তমান ঠিকানার তথ্য দিন');
                $('#submitBtn').text('সংরক্ষণ').removeClass('btn-success').addClass('btn-primary');
                $(this).addClass('d-none');
            });
        });
    </script>
@endsection
