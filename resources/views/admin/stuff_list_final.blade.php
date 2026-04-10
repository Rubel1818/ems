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
            font-size: 16px;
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
            margin-left: 5px;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .search-container {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .table td {
            font-size: 18px;
        }
    </style>

    <div class="container-fluid py-4">
        <div class="search-container shadow-sm">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <h3 class="fw-bold text-dark mb-1">কর্মকর্তা ব্যবস্থাপনা</h3>
                    <p class="text-muted small mb-0">পদবি অনুযায়ী ফিল্টার করুন অথবা সরাসরি খুঁজুন</p>
                </div>
                <div class="col-md-7">
                    <div class="row g-2 justify-content-end">
                        <div class="col-md-5">
                            <select id="designationFilter" class="form-select border-1 bg-light py-2">
                                <option value="">সকল পদবি</option>
                                @foreach ($allDesignations as $desig)
                                    <option value="{{ $desig->designation_name_bn }}">{{ $desig->designation_name_bn }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="text" id="customSearch" class="form-control border-1 bg-light py-2"
                                placeholder="নাম বা আইডি দিয়ে খুঁজুন...">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="stuffTable" class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3">কর্মকর্তার বিবরণ</th>
                                <th>পদবি</th>
                                <th class="text-center">স্ট্যাটাস</th>
                                <th class="text-end pe-4">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stuffList as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $item->name_ban }}</div>
                                        <div class="text-muted small">ID: #{{ $item->id }}</div>
                                    </td>
                                    <td class="designation-col">
                                        {{ $item->jobInfo->currentStuffDesignation->designation_name_bn ?? 'N/A' }}
                                    </td>
                                    <td class="text-center">
                                        @if ($item->status == 'approved')
                                            <span
                                                class="badge bg-success-subtle text-success border border-success-subtle">Approved</span>
                                        @elseif($item->status == 'reject')
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle"
                                                title="Reason: {{ $item->reject_reason }}">Rejected</span>
                                        @else
                                            <span
                                                class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end">
                                            <a href="{{ route('NormalUser.viewProfile', $item->id) }}"
                                                class="btn-action btn btn-outline-primary" title="Preview">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- <form action="{{ route('user.approve', $item->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn-action btn btn-success"
                                                    onclick="return confirm('অনুমোদন করতে চান?')" title="Approve">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form> --}}

                                            {{-- <button type="button" class="btn-action btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#rejectModal" data-id="{{ $item->id }}"
                                                data-name="{{ $item->name_ban }}" title="Reject">
                                                <i class="bi bi-x-lg"></i>
                                            </button> --}}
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
                    <h5 class="modal-title">রিজেক্ট করার কারণ</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p>ইউজার: <strong id="modalUserName"></strong></p>
                    <textarea name="reject_reason" class="form-control bg-light" rows="4" placeholder="কেন রিজেক্ট করা হচ্ছে..."
                        required></textarea>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="btn btn-danger px-4">রিজেক্ট নিশ্চিত করুন</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // DataTable ইনিশিয়ালাইজেশন
            var table = $('#stuffTable').DataTable({
                "dom": 'rtip', // ডিফল্ট সার্চ বক্স লুকানোর জন্য
                "language": {
                    "zeroRecords": "দুঃখিত, কোনো তথ্য পাওয়া যায়নি",
                    "info": "পেজ _PAGE_ (মোট _PAGES_ এর মধ্যে)",
                    "paginate": {
                        "next": "পরবর্তী",
                        "previous": "পূর্ববর্তী"
                    }
                },
                "pageLength": 10,
                "ordering": false
            });

            // পদবি অনুযায়ী ফিল্টার (Custom Filter)
            $('#designationFilter').on('change', function() {
                table.column(1).search(this.value).draw();
            });

            // কাস্টম সার্চ বক্স লজিক
            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });

            // মডাল লজিক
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
@endsection
