{{-- সাকসেস মেসেজ --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>সফল!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- সাধারণ এরর বা ডাটাবেজ এরর মেসেজ --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>দুঃখিত!</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>নিবন্ধন | মন্ত্রিপরিষদ বিভাগ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'nikosh', sans-serif;
            background-color: #f4f7f6;
            background-image: url("https://www.transparenttextures.com/patterns/cubes.png");
        }

        .top-stripe {
            height: 5px;
            background: linear-gradient(90deg, #006a4e 50%, #f42a41 50%);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1050;
        }

        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 15px 60px;
            /* উপরের এবং নিচের স্পেস কমানো হয়েছে */
        }

        .register-card {
            background: #ffffff;
            border-top: 5px solid #006a4e;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            /* প্যাডিং কমানো হয়েছে */
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 480px;
            animation: fadeIn 0.5s ease-out;
            z-index: 1;
        }

        /* হেডার স্পেস রিডাকশন */
        .header-section {
            margin-bottom: 10px !important;
        }

        .brand-logo {
            width: 45px;
            /* লোগো ছোট করা হয়েছে */
            margin-bottom: 2px;
        }

        .register-title {
            color: #006a4e;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0px;
        }

        .register-card hr {
            margin: 4px auto !important;
            width: 35px;
            border-top: 2px solid #f42a41;
            opacity: 1;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.8rem;
            /* ফন্ট সাইজ আরও ছোট করা হয়েছে */
            margin-bottom: 2px;
            color: #444;
        }

        .form-control {
            padding: 6px 10px;
            font-size: 0.85rem;
            border-radius: 4px;
            border: 1px solid #ced4da;
        }

        .input-group-text {
            padding: 6px 10px;
            font-size: 0.8rem;
            color: #006a4e;
            background: #f8f9fa;
        }

        .btn-register {
            background-color: #006a4e;
            color: white;
            font-weight: 700;
            width: 100%;
            padding: 8px;
            border: none;
            border-radius: 4px;
            font-size: 0.85rem;
            transition: all 0.3s;
            margin-top: 5px;
        }

        .btn-register:hover {
            background-color: #00523d;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: #222;
            color: #bbb;
            padding: 6px 0;
            font-size: 0.7rem;
            text-align: center;
            z-index: 1000;
            border-top: 2px solid #006a4e;
        }

        /* স্পেসিং অ্যাডজাস্টমেন্ট */
        .mb-3 {
            margin-bottom: 0.5rem !important;
        }

        .mb-4 {
            margin-bottom: 0.8rem !important;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="top-stripe"></div>

    <div class="register-container">
        <div class="register-card">
            <div class="text-center header-section">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="brand-logo">
                <h3 class="register-title">নতুন অ্যাকাউন্ট তৈরি করুন</h3>
                <p class="text-muted small mb-0" style="font-size: 0.75rem;">মন্ত্রিপরিষদ বিভাগ, বাংলাদেশ সচিবালয়</p>
                <hr>
            </div>

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">নাম (ইংরেজি)<span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-user"></i></span>
                            <input type="text" class="form-control" name="name_eng" required
                                placeholder="English Name">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">নাম (বাংলা)<span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-user"></i></span>
                            <input type="text" class="form-control" name="name_ban" required placeholder="বাংলা নাম">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">মোবাইল<span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('mobile') is-invalid @enderror" name="mobile"
                            required placeholder="017XXXXXXXX">
                        @error('mobile')
                            <div class="invalid-feedback fw-bold">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NID<span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nid') is-invalid @enderror" name="nid"
                            required placeholder="NID Number">
                        @error('nid')
                            <div class="invalid-feedback fw-bold">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">ইমেইল<span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                        required placeholder="mail@example.com">

                    @error('email')
                        <div class="invalid-feedback fw-bold">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">পাসওয়ার্ড<span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" required placeholder="••••••••">
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">নিশ্চিত করুন<span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password_confirmation" required
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="btn btn-register shadow-sm">নিবন্ধন করুন</button>
            </form>

            <div class="text-center mt-2 pt-2 border-top">
                <p class="small text-muted mb-0" style="font-size: 0.8rem;">অ্যাকাউন্ট আছে? <a
                        href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">লগইন করুন</a>
                </p>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            &copy; {{ date('Y') }} মন্ত্রিপরিষদ বিভাগ | সর্বস্বত্ব সংরক্ষিত
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
