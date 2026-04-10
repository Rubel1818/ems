@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nikosh', sans-serif;
        }
    </style>
    {{-- সংরক্ষিত ব্যাংক তথ্য তালিকা --}}
    @if ($bankInfo->count() > 0)
        <div class="card shadow-sm border-1 mb-4 overflow-hidden">
            <div class="card-header bg-light py-3 border-bottom">
                <h6 class="mb-0 fw-bold text-secondary">
                    <i class="bi bi-list-ul me-2"></i>ব্যাংক হিসাব সম্পর্কিত তথ্য
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-secondary">
                            <tr class="text-nowrap">
                                <th class="ps-4 py-3">ব্যাংকের নাম</th>
                                <th class="py-3">শাখা</th>
                                <th class="py-3">হিসাবের নাম</th>
                                <th class="py-3">হিসাব নম্বর</th>
                                <th class="py-3">ধরন</th>
                                <th class="py-3">রাউটিং নম্বর</th>
                                <th class="text-center py-3">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bankInfo as $info)
                                <tr>
                                    <td class="ps-4">
                                        <span class="fw-bold text-dark">{{ $info->bank_name }}</span>
                                    </td>
                                    <td>{{ $info->branch_name }}</td>
                                    <td>{{ $info->account_name }}</td>
                                    <td>
                                        <code class="fw-bold text-primary" style="font-size: 0.9rem;">
                                            {{ $info->account_number }}
                                        </code>
                                    </td>
                                    <td>
                                        <span
                                            class="badge {{ $info->account_type == 'savings' ? 'bg-info' : 'bg-secondary' }} rounded-pill">
                                            {{ $info->account_type == 'savings' ? 'সঞ্চয়ী' : 'চলতি' }}
                                        </span>
                                    </td>
                                    <td>{{ $info->routing_number ?: '-' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- এডিট বাটন --}}
                                            @if ($info->status != 0)
                                                <button type="button"
                                                    class="btn btn-outline-success btn-sm rounded-circle shadow-sm edit-action-btn"
                                                    data-id="{{ $info->id }}" data-bank="{{ $info->bank_name }}"
                                                    data-branch="{{ $info->branch_name }}"
                                                    data-routing="{{ $info->routing_number }}"
                                                    data-acc_name="{{ $info->account_name }}"
                                                    data-acc_no="{{ $info->account_number }}"
                                                    data-type="{{ $info->account_type }}"
                                                    style="width: 32px; height: 32px;" title="এডিট করুন">
                                                    <i class="bi bi-pencil-fill" style="font-size: 0.8rem;"></i>
                                                </button>

                                                {{-- ডিলিট বাটন --}}
                                                <form action="{{ route('employee.job.bank-info.delete', $info->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-outline-danger btn-sm rounded-circle shadow-sm"
                                                        style="width: 32px; height: 32px;"
                                                        onclick="return confirm('আপনি কি নিশ্চিতভাবে এটি মুছে ফেলতে চান?')"
                                                        title="মুছে ফেলুন">
                                                        <i class="bi bi-trash-fill" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <div>অনুমোদিত</div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-bank2 fs-1"></i>
                                            <p class="mt-2 mb-0">কোনো তথ্য পাওয়া যায়নি।</p>
                                        </div>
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

    <hr>

    {{-- এই একটি ফর্মই ইনসার্ট এবং এডিট উভয় কাজ করবে --}}
    <form action="{{ route('NormalUser.bankInfoFormStore') }}" method="POST" id="mainBankForm">
        @csrf
        {{-- এই হিডেন ফিল্ডটি এডিট করার সময় আইডি ধরে রাখবে --}}
        <input type="hidden" name="bank_info_id" id="bank_info_id">

        <div class="card shadow-sm mb-4 border-primary" id="form-container">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold " id="form-title">
                    <i class="bi bi-bank me-2"></i>ব্যাংক হিসাবের তথ্য যোগ করুন
                </h5>
                <button type="button" class="btn btn-sm text-danger d-none" id="cancel-edit" onclick="resetForm()">বাতিল
                    করুন</button>
            </div>
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ব্যাংকের নাম</label>
                        <input type="text" class="form-control" name="bank_name" id="bank_name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">শাখার নাম</label>
                        <input type="text" class="form-control" name="branch_name" id="branch_name" required>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ব্যাংক রাউটিং নম্বর</label>
                        <input type="text" class="form-control" name="routing_number" id="routing_number" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ব্যাংক হিসাবের নাম (ইংরেজি)</label>
                        <input type="text" class="form-control" name="account_name" id="account_name" required>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">হিসাব নম্বর</label>
                        <input type="text" class="form-control" name="account_number" id="account_number" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label d-block fw-semibold">ব্যাংক হিসাবের ধরন</label>
                        <div class="mt-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="account_type" id="savings"
                                    value="savings" checked>
                                <label class="form-check-label" for="savings">সঞ্চয়ী</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="account_type" id="current"
                                    value="current">
                                <label class="form-check-label" for="current">চলতি</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4" id="submit-btn">
                        <i class="bi bi-check-circle me-2"></i>সংরক্ষণ করুন
                    </button>
                </div>
            </div>
        </div>
    </form>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.edit-action-btn').on('click', function() {
                // ১. বাটন থেকে ডাটা সংগ্রহ
                const id = $(this).data('id');
                const bank = $(this).data('bank');
                const branch = $(this).data('branch');
                const routing = $(this).data('routing');
                const acc_name = $(this).data('acc_name');
                const acc_no = $(this).data('acc_no');
                const type = $(this).data('type');

                // ২. ফর্মে ডাটা বসানো
                $('#bank_info_id').val(id); // হিডেন ফিল্ডে আইডি সেট
                $('#bank_name').val(bank);
                $('#branch_name').val(branch);
                $('#routing_number').val(routing);
                $('#account_name').val(acc_name);
                $('#account_number').val(acc_no);

                if (type === 'savings') {
                    $('#savings').prop('checked', true);
                } else {
                    $('#current').prop('checked', true);
                }

                // ৩. ফর্মের ডিজাইন পরিবর্তন (Edit Mode)
                $('#form-title').html('<i class="bi bi-pencil-square me-2"></i>ব্যাংক তথ্য আপডেট করুন');
                $('#submit-btn').html('<i class="bi bi-arrow-repeat me-2"></i>আপডেট করুন')
                    .removeClass('btn-primary').addClass('btn-success');
                $('#cancel-edit').removeClass('d-none');
                $('#form-container').removeClass('border-primary').addClass('border-success');

                // স্ক্রল করে ফর্মে নিয়ে যাওয়া
                $('html, body').animate({
                    scrollTop: $("#mainBankForm").offset().top - 100
                }, 200);
            });
        });

        // ফর্ম রিসেট করার ফাংশন
        function resetForm() {
            $('#mainBankForm')[0].reset();
            $('#bank_info_id').val(''); // আইডি ক্লিয়ার করা
            $('#form-title').html('<i class="bi bi-bank me-2"></i>ব্যাংক হিসাবের তথ্য যোগ করুন');
            $('#submit-btn').html('<i class="bi bi-check-circle me-2"></i>সংরক্ষণ করুন')
                .removeClass('btn-success').addClass('btn-primary');
            $('#cancel-edit').addClass('d-none');
            $('#form-container').removeClass('border-success').addClass('border-primary');
        }
    </script>
@endsection
