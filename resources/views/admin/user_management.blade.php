@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        .user-management-area {
            font-family: 'Nikosh', sans-serif;
            background-color: #f4f7f6;
            min-height: 100vh;
        }

        .page-title { font-size: 26px; font-weight: 800; color: #1a202c; }

        /* Stats Card Modern Look */
        .stats-card {
            background: #ffffff;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .stats-card:hover { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }

        /* DataTable Customization */
        .main-card { border-radius: 15px; border: none; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        
        #userTable thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            border-bottom: 2px solid #edf2f7;
            padding: 15px;
        }

        .avatar-box {
            width: 48px; height: 48px;
            background: #edf2f7;
            color: #4a5568;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 18px;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-approved { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef9c3; color: #854d0e; }

        /* Hide Default Search but keep functionality */
        .dataTables_wrapper .dataTables_filter { display: none; }
        .dataTables_wrapper .dataTables_length { display: none; }
    </style>

    <div class="user-management-area py-4 container-fluid">
        <div class="row align-items-center mb-4">
            <div class="col-md-7">
                <h1 class="page-title mb-1">
                    <i class="fas fa-shield-alt text-primary me-2"></i>প্রশাসন ও ইউজার ম্যানেজমেন্ট
                </h1>
                <p class="text-muted mb-0">অফিসের সকল কর্মকর্তাদের তথ্য ও এক্সেস লেভেল এখান থেকে নিয়ন্ত্রণ করুন</p>
            </div>
            <div class="col-md-5 text-md-end">
                <div class="stats-card d-inline-block p-3 mt-3 mt-md-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-users text-primary fs-4"></i>
                        </div>
                        <div class="text-start">
                            <small class="text-muted d-block fw-bold">মোট নিবন্ধিত ইউজার</small>
                            <span class="h4 fw-bold text-dark mb-0">{{ $users->total() }} জন</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4 animate__animated animate__fadeIn">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card main-card shadow-sm">
            <div class="card-body bg-white border-bottom p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="small fw-bold text-muted mb-1">সার্চ করুন</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" id="userSearch" class="form-control bg-light border-start-0" placeholder="নাম, মোবাইল বা ইমেইল...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold text-muted mb-1">স্ট্যাটাস ফিল্টার</label>
                        <select id="statusFilter" class="form-select bg-light">
                            <option value="">সকল স্ট্যাটাস</option>
                            <option value="অনুমোদিত">অনুমোদিত</option>
                            <option value="অপেক্ষমান">অপেক্ষমান</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold text-muted mb-1">রোল ফিল্টার</label>
                        <select id="roleFilter" class="form-select bg-light">
                            <option value="">সকল রোল</option>
                            @foreach ($roles as $role)
                                <option value="{{ ucfirst($role->name) }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button onclick="window.location.reload()" class="btn btn-dark w-100">
                            <i class="fas fa-sync-alt me-1"></i> রিসেট
                        </button>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="userTable" class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ব্যবহারকারীর তথ্য</th>
                            <th class="text-center">স্ট্যাটাস</th>
                            <th class="text-center">রোল (Role)</th>
                            <th class="text-end pe-4">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-box me-3 shadow-sm border">
                                            @if ($user->personalDetails && $user->personalDetails->photo)
                                                <img src="{{ asset('storage/' . $user->personalDetails->photo) }}" class="rounded-3" style="width:100%; height:100%; object-fit:cover;">
                                            @else
                                                <span>{{ strtoupper(substr($user->name_eng ?? $user->name, 0, 1)) }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $user->name_ban }}</div>
                                            <div class="small text-muted"><i class="fas fa-phone-alt me-1"></i>{{ $user->mobile }}</div>
                                            <div class="small text-muted"><i class="far fa-envelope me-1"></i>{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if ($user->is_approved)
                                        <span class="status-badge badge-approved border border-success">
                                            <i class="fas fa-check-circle me-1"></i>অনুমোদিত
                                        </span>
                                    @else
                                        <span class="status-badge badge-pending border border-warning">
                                            <i class="fas fa-clock me-1"></i>অপেক্ষমান
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.users.role', $user->id) }}" method="POST">
                                        @csrf
                                        <select name="role" onchange="this.form.submit()" class="role-select form-select form-select-sm d-inline-block w-auto shadow-sm">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                    {{ ucfirst($role->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                    <span class="d-none">{{ $user->roles->first() ? ucfirst($user->roles->first()->name) : '' }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        @if (!$user->is_approved)
                                            <form action="{{ route('admin.users.approve', $user->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success px-3 rounded-pill shadow-sm" title="অনুমোদন দিন">
                                                    অনুমোদন <i class="fas fa-user-check ms-1"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="ডিলিট করুন">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5">কোনো ইউজার পাওয়া যায়নি</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white border-0 p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="text-muted small">
                        রেকর্ড দেখাচ্ছে: <strong>{{ $users->firstItem() }}</strong> থেকে <strong>{{ $users->lastItem() }}</strong> (মোট: {{ $users->total() }})
                    </div>
                    <div>
                        {{ $users->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#userTable').DataTable({
                "paging": false, // লারাভেল সার্ভার সাইড পেজিনেশন ব্যবহার করায় এটি অফ
                "info": false,
                "ordering": true,
                "responsive": true,
                "language": {
                    "zeroRecords": "দুঃখিত, কোনো ইউজার খুঁজে পাওয়া যায়নি",
                    "search": "খুঁজুন:"
                }
            });

            // কাস্টম সার্চবক্স লজিক
            $('#userSearch').on('keyup', function() {
                table.search(this.value).draw();
            });

            // স্ট্যাটাস ফিল্টার লজিক
            $('#statusFilter').on('change', function() {
                table.column(1).search(this.value).draw();
            });

            // রোল ফিল্টার লজিক
            $('#roleFilter').on('change', function() {
                table.column(2).search(this.value).draw();
            });
        });
    </script>
@endsection