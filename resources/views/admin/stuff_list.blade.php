@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <style>
        body {
            font-family: 'Nikosh', sans-serif;
            background-color: #f8f9fa;
        }

        .card {
            border-radius: 15px;
            border: none;
        }

        .table thead th {
            background-color: #f1f4f9;
            color: #333;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
            border-bottom: none;
        }

        .badge {
            font-weight: 500;
            padding: 0.6em 0.9em;
            border-radius: 8px;
            font-size: 14px;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* DataTables Custom Style */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0;
            margin-left: 5px;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: none;
            border-color: #4e73df;
        }
    </style>

    <div class="container-fluid py-4">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h3 class="fw-bold text-primary mb-1"><i class="bi bi-people-fill me-2"></i>কর্মকর্তা ব্যবস্থাপনা
                        </h3>
                        <p class="text-muted mb-0">অ্যাপ্রুভ বা রিজেক্ট করতে নিচের ডাইনামিক টেবিলটি ব্যবহার করুন</p>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <span class="badge bg-primary">মোট ডাটা: {{ count($stuffList) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="stuffTable" class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="py-3">কর্মকর্তার বিবরণ</th>
                                <th>পদবি</th>
                                <th class="text-center">স্ট্যাটাস</th>
                                <th class="text-end">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stuffList as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3 bg-light rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <i class="bi bi-person text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark fs-6">{{ $item->name_ban }}</div>
                                                <div class="text-muted x-small">ID: #{{ $item->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span
                                            class="text-dark">{{ $item->jobInfo->currentStuffDesignation->designation_name_bn ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if ($item->status == 'approved')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-check-circle me-1"></i> Approved
                                            </span>
                                        @elseif($item->status == 'reject')
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle"
                                                title="কারণ: {{ $item->reject_reason }}">
                                                <i class="bi bi-x-circle me-1"></i> Rejected
                                            </span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                                <i class="bi bi-clock me-1"></i> Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('NormalUser.viewProfile', $item->id) }}"
                                                class="btn-action btn btn-outline-info" title="প্রিভিউ">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            @role('employee')
                                                <button type="button" class="btn btn-sm btn-primary add-file-btn"
                                                    data-id="{{ $item->id }}"
                                                    data-name="{{ $item->user->name_ban ?? 'কর্মচারী' }}" data-bs-toggle="modal"
                                                    data-bs-target="#uploadModal"
                                                    data-file="{{ $item->serviceBook ? $item->serviceBook->file_path : '' }}">
                                                    {{-- এখানে > ক্লোজ করা হয়েছে --}}

                                                    <i class="bi bi-file-earmark-arrow-up"></i> সার্ভিসবুক আপলোড
                                                </button>

                                                <button type="button" class="btn btn-sm btn-outline-danger add-case-btn"
                                                    data-id="{{ $item->id }}"
                                                    data-name="{{ $item->user->name_ban ?? 'কর্মচারী' }}"
                                                    data-bs-toggle="modal" data-bs-target="#caseModal"
                                                    title="মামলার তথ্য যোগ করুন">
                                                    <i class="bi bi-gavel"></i> মামলার তথ্য
                                                </button>
                                            @endrole

                                            @role('employee')
                                                @if ($item->status != 'addFile')
                                                    <form action="{{ route('user.add.file', $item->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn-action btn btn-success"
                                                            onclick="return confirm('আপনি কি নিশ্চিতভাবে প্রেরণ করতে চান?')"
                                                            title="প্রেরণ">
                                                            <i class="bi bi-send"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endrole
                                            @role('Ictadmin')
                                                @if ($item->status != 'checked')
                                                    <form action="{{ route('user.checked', $item->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn-action btn btn-success"
                                                            onclick="return confirm('আপনি কি নিশ্চিতভাবে প্রেরণ করতে চান?')"
                                                            title="প্রেরণ">
                                                            <i class="bi bi-send"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endrole
                                            @role('admin')
                                                @if ($item->status != 'approved')
                                                    <form action="{{ route('user.approve', $item->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn-action btn btn-success"
                                                            onclick="return confirm('আপনি কি নিশ্চিতভাবে অনুমোদন করতে চান?')"
                                                            title="অনুমোদন">
                                                            <i class="bi bi-check-lg"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endrole
                                            {{-- @if ($item->status != 'reject')
                                                <button type="button" class="btn-action btn btn-danger"
                                                    data-bs-toggle="modal" data-bs-target="#rejectModal"
                                                    data-id="{{ $item->id }}" data-name="{{ $item->name_ban }}"
                                                    title="বাতিল">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                                </form>
                                            @endif --}}

                                            @if ($item->status != 'reject')
                                                <button type="button" class="btn-action btn btn-danger"
                                                    data-bs-toggle="modal" data-bs-target="#rejectModal"
                                                    data-id="{{ $item->id }}" data-name="{{ $item->name_ban }}"
                                                    title="বাতিল">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="rejectForm" action="" method="POST" class="modal-content border-0 shadow">
                @csrf
                <div class="modal-header bg-danger text-white border-0">
                    <h5 class="modal-title fw-bold">রিজেক্ট করার কারণ</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-warning mb-3 border-0 small">
                        ইউজার: <strong id="modalUserName" class="text-dark"></strong>-কে রিজেক্ট করা হচ্ছে।
                    </div>
                    <div class="form-group">
                        <label class="mb-2 fw-bold small text-muted">মন্তব্য/কারণ লিখুন:</label>
                        <textarea name="reject_reason" class="form-control border-light-subtle bg-light" rows="4"
                            placeholder="কেন রিজেক্ট করা হচ্ছে তা বিস্তারিত লিখুন..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="btn btn-danger px-4 shadow-sm">রিজেক্ট নিশ্চিত করুন</button>
                </div>
            </form>
        </div>
    </div>
    {{-- //সার্ভিস বুক আপলোড করা --}}
    {{-- <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('employee.service_book.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">সার্ভিস বুক আপলোড: <span id="staffName" class="text-primary"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="modal_user_id">

                        <div class="mb-3">
                            <label class="form-label fw-bold">স্ক্যানকৃত সার্ভিস বুক (PDF/Image)</label>
                            <input type="file" name="file_path" class="form-control" required>
                            <small class="text-muted">সর্বোচ্চ সাইজ: 2MB</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="btn btn-success">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('employee.service_book.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">সার্ভিস বুক: <span id="staffName" class="text-white"></span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="modal_user_id">

                        <div id="previous_file_section" class="mb-4 p-3 border border-success rounded bg-light"
                            style="display: none;">
                            <label class="form-label fw-bold text-success"><i class="bi bi-file-check"></i> বর্তমানে
                                আপলোডকৃত ফাইল:</label>
                            <div class="d-flex align-items-center justify-content-between p-2 bg-white border rounded">
                                <span class="text-truncate" style="max-width: 200px;"><i
                                        class="bi bi-file-earmark-pdf text-danger"></i> Service_Book.pdf</span>
                                <a href="#" id="view_service_book" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> দেখুন
                                </a>
                            </div>
                            <hr>
                            <small class="text-muted">নতুন ফাইল আপলোড করলে আগেরটি পরিবর্তিত হয়ে যাবে।</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">নতুন সার্ভিস বুক আপলোড (PDF/Image)</label>
                            <input type="file" name="file_path" class="form-control" required>
                            <small class="text-muted">সর্বোচ্চ সাইজ: 2MB</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="btn btn-success">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- // মামলার তথ্য যোগ করার জন্য মডাল --}}
    <div class="modal fade" id="caseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('employee.disciplinary.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title">বিভাগীয় মামলা/শাস্তির তথ্য: <span id="caseStaffName"></span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" name="user_id" id="case_modal_user_id">

                        <div class="mb-4 p-3 border rounded bg-light">
                            <label class="form-label fw-bold d-block">বিভাগীয় মামলা বা শাস্তির রেকর্ড আছে কি?</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="has_case" id="case_yes"
                                    value="yes">
                                <label class="form-check-label text-danger fw-bold" for="case_yes">হ্যাঁ, আছে</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="has_case" id="case_no"
                                    value="no" checked>
                                <label class="form-check-label text-success fw-bold" for="case_no">না, নেই</label>
                            </div>
                        </div>

                        <div id="case_details_section" style="display: none;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">রায়ের তারিখ</label>
                                    <input type="date" name="judgment_date" id="judgment_date" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">শাস্তির ধরন</label>
                                    <select name="punishment_type" id="punishment_type" class="form-select">
                                        <option value="" selected disabled>নির্বাচন করুন</option>
                                        <option value="লঘু দণ্ড">লঘু দণ্ড</option>
                                        <option value="গুরু দণ্ড">গুরু দণ্ড</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">মামলার বিষয়</label>
                                    <input type="text" name="case_subject" id="case_subject" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">শাস্তির বিবরণ ও কারণ</label>
                                    <textarea name="punishment_details" id="punishment_details" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">আদেশের কপি আপলোড</label>
                                    <input type="file" name="case_file" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="btn btn-primary" id="save_btn">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // DataTable ইনিশিয়ালাইজেশন
            $('#stuffTable').DataTable({
                "language": {
                    "lengthMenu": "দেখান _MENU_ টি",
                    "zeroRecords": "দুঃখিত, কোনো তথ্য পাওয়া যায়নি",
                    "info": "পেজ _PAGE_ (মোট _PAGES_ এর মধ্যে)",
                    "infoEmpty": "কোনো তথ্য নেই",
                    "infoFiltered": "(_MAX_ টি তথ্য থেকে ফিল্টার করা)",
                    "search": "খুঁজুন:",
                    "paginate": {
                        "next": "পরবর্তী",
                        "previous": "পূর্ববর্তী"
                    }
                },
                "dom": '<"d-flex justify-content-between align-items-center mb-3"lf>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
                "pageLength": 10,
                "ordering": true
            });

            // রিজেক্ট মডাল লজিক
            const rejectModal = document.getElementById('rejectModal');
            rejectModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const userId = button.getAttribute('data-id');
                const userName = button.getAttribute('data-name');
                const form = document.getElementById('rejectForm');
                form.action = `/admin/reject/${userId}`;
                document.getElementById('modalUserName').textContent = userName;
            });
        });
    </script>
    <script>
        document.querySelectorAll('.add-file-btn').forEach(button => {
            button.addEventListener('click', function() {
                const userId = this.getAttribute('data-id');
                const userName = this.getAttribute('data-name');

                const filePath = this.getAttribute('data-file'); // ডাটাবেসে থাকা ফাইলের পাথ

                document.getElementById('modal_user_id').value = userId;
                document.getElementById('staffName').innerText = userName;

                const prevSection = document.getElementById('previous_file_section');
                const viewLink = document.getElementById('view_service_book');

                // যদি আগে থেকেই ফাইল আপলোড করা থাকে
                if (filePath && filePath !== '') {
                    prevSection.style.display = 'block';
                    // লারাভেলের স্টোরেজ পাথে ফাইল সেট করা
                    viewLink.setAttribute('href', '/storage/' + filePath);
                } else {
                    prevSection.style.display = 'none';
                }
            });
        });
        document.getElementsByName('has_case').forEach(radio => {
            radio.addEventListener('change', function() {
                const section = document.getElementById('case_details_section');
                const fields = ['judgment_date', 'punishment_type', 'case_subject', 'punishment_details'];

                if (this.value === 'yes') {
                    section.style.display = 'block';
                    // ফিল্ডগুলো required করে দেওয়া যাতে তথ্য ছাড়া সেভ না হয়
                    fields.forEach(id => document.getElementById(id).setAttribute('required', 'required'));
                } else {
                    section.style.display = 'none';
                    // ফিল্ডগুলো থেকে required সরিয়ে নেওয়া
                    fields.forEach(id => document.getElementById(id).removeAttribute('required'));
                }
            });
        });

        // মডাল ওপেন করার সময় আগের সিলেকশন রিসেট করা
        document.querySelectorAll('.add-case-btn').forEach(button => {
            button.addEventListener('click', function() {
                const userId = this.getAttribute('data-id');
                const userName = this.getAttribute('data-name');

                document.getElementById('case_modal_user_id').value = userId;
                document.getElementById('caseStaffName').innerText = userName;
                document.getElementById('case_no').checked = true;
                document.getElementById('case_details_section').style.display = 'none';
                const allFields = ['judgment_date', 'punishment_type', 'case_subject',
                    'punishment_details'
                ];
                allFields.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
            });
        });
    </script>
@endsection
