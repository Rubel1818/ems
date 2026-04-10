<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Job Information Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'SolaimanLipi', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .main-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .content-area {
            flex-grow: 1;
            width: 100%;
            padding: 20px;
        }

        .form-container {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .form-header {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .form-header h5 {
            color: #1a1a1a;
            font-weight: 700;
            margin: 0;
        }

        .card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            color: #2c3e50;
        }

        label {
            font-weight: 500;
            color: #495057;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
        }

        .btn-save {
            padding: 10px 30px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    @include('employees.header')

    <div class="main-wrapper">
        @include('employees.sidebar')

        <div class="content-area">
            <div class="container-fluid">
                @role('staff')
                    <div class="form-header">
                        @if (auth()->user()->status === 'draft')
                            <h5><i class="bi bi-briefcase me-2"></i>চাকরি সম্পর্কিত তথ্যাদি সম্পূর্ণ করুন</h5>
                        @endif
                    </div>
                @endrole

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif



                @yield('content')

            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
