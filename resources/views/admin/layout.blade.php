@include('employees.header')

<style>
    :root {
        --primary-color: #006a4e;
        --bg-soft: #f4f7f6;
        --sidebar-width: 250px;
    }

    body {
        background-color: var(--bg-soft);
        font-family: 'Hind Siliguri', 'Segoe UI', sans-serif;
        font-size: 0.85rem;
    }

    .main-wrapper {
        display: flex;
        min-height: 100vh;
    }

    .content-area {
        flex-grow: 1;
        padding: 20px;
        width: calc(100% - var(--sidebar-width));
    }

    /* Stats Card */
    .stats-card {
        background: white;
        border-radius: 8px;
        padding: 15px;
        border-left: 4px solid var(--primary-color);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    /* Main Table Card */
    .main-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        background: white;
        overflow: hidden;
    }

    .card-header-custom {
        background: white;
        padding: 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    /* Table Design */
    .table thead th {
        background-color: #f8fbf9;
        font-weight: 700;
        color: #444;
        padding: 12px 15px;
        font-size: 0.8rem;
        border-bottom: 2px solid #edf2ef;
        text-transform: uppercase;
    }

    .table tbody tr:hover {
        background-color: #f9f9f9;
    }

    /* Avatar Design */
    .avatar-box {
        width: 38px;
        height: 38px;
        background-color: #e8f3ee;
        color: var(--primary-color);
        border: 1px solid #d1e4dc;
    }

    /* Custom Select */
    .role-select {
        border: 1px solid #dce1e6;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.8rem;
        background-color: #fcfcfc;
        transition: 0.3s;
    }

    .role-select:focus {
        border-color: var(--primary-color);
        box-shadow: none;
    }

    /* Buttons */
    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: 0.2s;
    }
</style>

<div class="main-wrapper">
    @include('employees.sidebar')

    <main class="content-area">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'ভুল হয়েছে!',
                        text: "{{ session('error') }}",
                        confirmButtonText: 'ঠিক আছে'
                    });
                </script>
            @endif

            @yield('content')


        </div>
    </main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // অটোমেটিক অ্যালার্ট ক্লোজ
    setTimeout(() => {
        let alert = document.querySelector('.alert');
        if (alert) alert.style.display = 'none';
    }, 4000);
</script>
