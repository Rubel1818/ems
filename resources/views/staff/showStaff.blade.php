@extends('user.createForm.layout')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-people-fill me-2"></i>স্টাফ তালিকা</h5>
            <a href="{{ route('staff.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> নতুন স্টাফ যোগ করুন
            </a>
        </div>
        <div class="card-body">
            
            @if (session('status'))
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ক্রমিক</th>
                            <th>নাম (বাংলা ও ইংরেজি)</th>
                            <th>মোবাইল ও ইমেইল</th>
                            <th>এনআইডি (NID)</th>
                            <th>স্ট্যাটাস</th>
                            <th class="text-center">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staffs as $key => $staff)
                        <tr>
                            <td>{{ $staffs->firstItem() + $key }}</td>
                            <td>
                                <div class="fw-bold">{{ $staff->name_ban }}</div>
                                <small class="text-muted">{{ $staff->name_eng }}</small>
                            </td>
                            <td>
                                <div><i class="bi bi-telephone small"></i> {{ $staff->mobile }}</div>
                                <div class="small text-muted"><i class="bi bi-envelope small"></i> {{ $staff->email }}</div>
                            </td>
                            <td>{{ $staff->nid }}</td>
                            <td>
                                @if($staff->is_approved)
                                    <span class="badge bg-success-soft text-success border border-success px-3">অনুমোদিত</span>
                                @else
                                    <span class="badge bg-warning-soft text-warning border border-warning px-3">পেন্ডিং</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="#" class="btn btn-outline-primary btn-sm" title="সম্পাদনা"><i class="bi bi-pencil"></i></a>
                                    <a href="#" class="btn btn-outline-info btn-sm" title="বিস্তারিত"><i class="bi bi-eye"></i></a>
                                    <button class="btn btn-outline-danger btn-sm" title="মুছে ফেলুন"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">কোনো স্টাফ পাওয়া যায়নি।</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $staffs->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-soft { background-color: rgba(40, 167, 69, 0.1); }
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
    .table thead th { font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; }
</style>
@endsection