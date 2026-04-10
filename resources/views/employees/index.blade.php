@include('employees.header')

<style>
    /* আপনার আগের স্টাইলগুলো এখানে থাকবে, টেবিলের জন্য নিচের টুকু যোগ/আপডেট করুন */
    .table-compact td {
        padding: 8px 15px !important;
    }

    .avatar-sm i {
        font-size: 1.1rem;
    }

    .search-group input {
        border-radius: 20px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        @include('employees.sidebar')

        <main class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item"><a href="#"
                                    class="text-muted text-decoration-none">প্যানেল</a></li>
                            <li class="breadcrumb-item active fw-bold text-primary">কর্মচারী ব্যবস্থাপনা</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('employees.create') }}" class="btn btn-add text-white rounded-pill shadow-sm">
                    <i class="bi bi-plus-lg me-2"></i>নতুন যোগ করুন</a>
            </div>

            <div class="filter-wrapper shadow-sm">
                <div class="d-flex gap-3 align-items-center flex-grow-1">
                    <div class="search-group position-relative">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" id="customSearch"
                            class="form-control form-control-sm ps-5 border-light-subtle"
                            placeholder="নাম বা আইডি দিয়ে খুঁজুন...">
                    </div>
                    <div style="min-width: 200px;">
                        <select class="form-select form-select-sm border-light-subtle" id="designationFilter">
                            <option value="">সকল পদবি (ফিল্টার)</option>
                            @foreach ($allDesignations as $designation)
                                <option value="{{ $designation->designation_name_bn }}">
                                    {{ $designation->designation_name_bn }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-info-circle me-1"></i> মোট: <span
                        class="fw-bold text-dark">{{ $employees->count() }}</span>
                </div>
            </div>


        </main>
    </div>
</div>

<script>
    $(document).ready(function() {
        var table = $('#employeesTable').DataTable({
            paging: true,
            ordering: true,
            info: true,
            pageLength: 10,
            dom: 'rtip',
            language: {
                zeroRecords: "কোনো তথ্য পাওয়া যায়নি",
                info: "মোট _TOTAL_ জন",
                paginate: {
                    next: "→",
                    previous: "←"
                }
            }
        });

        $('#customSearch').on('keyup', function() {
            table.search(this.value).draw();
        });

        $('#designationFilter').on('change', function() {
            table.column(2).search(this.value).draw();
        });
    });

    // আপনার পূর্বের approveEmployee ফাংশনটি এখানে থাকবে...
</script>
