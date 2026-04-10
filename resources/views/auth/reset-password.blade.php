<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>পাসওয়ার্ড রিসেট | মন্ত্রিপরিষদ বিভাগ</title>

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
            display: flex;
            flex-direction: column;
        }

        /* Top Bar Flag Style */
        .top-stripe {
            height: 5px;
            background: linear-gradient(90deg, #006a4e 50%, #f42a41 50%);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1050;
        }

        .reset-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 20px 100px;
        }

        /* Govt Style Card */
        .reset-card {
            background: #ffffff;
            border-top: 5px solid #006a4e;
            border-radius: 8px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            animation: fadeIn 0.6s ease-out;
        }

        .brand-logo {
            width: 80px;
            height: auto;
            margin-bottom: 15px;
        }

        .reset-title {
            color: #006a4e;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .form-label {
            color: #444;
            font-weight: 600;
        }

        .form-control {
            border: 1px solid #ced4da;
            padding: 12px;
            border-radius: 4px;
        }

        .form-control:focus {
            border-color: #006a4e;
            box-shadow: 0 0 0 0.25rem rgba(0, 106, 78, 0.15);
        }

        /* Button - Govt Green */
        .btn-reset {
            background-color: #006a4e;
            border: none;
            color: white;
            padding: 12px;
            font-weight: 700;
            width: 100%;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .btn-reset:hover {
            background-color: #00523d;
            box-shadow: 0 4px 12px rgba(0, 106, 78, 0.2);
        }

        .input-group-text {
            background-color: #f8f9fa;
            color: #006a4e;
            border: 1px solid #ced4da;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: #222;
            color: #bbb;
            padding: 15px 0;
            font-size: 0.85rem;
            text-align: center;
            z-index: 1000;
            border-top: 3px solid #f42a41;
        }
    </style>
</head>

<body>
    <div class="top-stripe"></div>

    <div class="reset-container">
        <div class="reset-card">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="brand-logo">
                <h3 class="reset-title">পাসওয়ার্ড পরিবর্তন</h3>
                <p class="text-muted small">নিরাপত্তার জন্য নতুন পাসওয়ার্ড সেট করুন</p>
                <hr style="width: 50px; margin: 10px auto; border-top: 3px solid #f42a41;">
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small border-0 shadow-sm mb-4"
                    style="background-color: #fff5f5; color: #c53030;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-3">
                    <label for="email" class="form-label small">ইমেইল ঠিকানা</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email', $request->email) }}" required autofocus placeholder="আপনার ইমেইল">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small">নতুন পাসওয়ার্ড</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required
                            placeholder="••••••••" autocomplete="new-password">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label small">পাসওয়ার্ড নিশ্চিত করুন</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-shield-check"></i></span>
                        <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation" required placeholder="••••••••" autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" class="btn btn-reset shadow-sm">
                    পাসওয়ার্ড রিসেট করুন <i class="fa fa-key ms-2"></i>
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <a href="{{ route('login') }}" class="text-decoration-none small text-success fw-bold">
                    <i class="fa fa-arrow-left me-1"></i> লগইন পেজে ফিরে যান
                </a>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            &copy; {{ date('Y') }} মন্ত্রিপরিষদ বিভাগ | কারিগরি সহায়তায়: মো: এবাদুল হক রুবেল
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
