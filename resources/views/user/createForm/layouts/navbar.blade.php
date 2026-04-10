<nav class="navbar navbar-expand-lg navbar-dark main-navbar sticky-top">

    <div class="container-fluid">

        <!-- Sidebar Toggle -->
        <button class="btn text-white me-3" id="sidebarToggle">
            <i class="bi bi-list fs-3"></i>
        </button>

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">

            <img src="{{ asset('images/logo.png') }}" height="40" class="me-2">

            <div class="d-flex flex-column">

                <span class="fw-bold">মন্ত্রিপরিষদ বিভাগ</span>

                <small class="text-white-50" style="font-size:11px">
                    গণপ্রজাতন্ত্রী বাংলাদেশ সরকার
                </small>

            </div>

        </a>

        <ul class="navbar-nav ms-auto align-items-center">

            <li class="nav-item dropdown">

                <a class="nav-link dropdown-toggle d-flex align-items-center user-pill" data-bs-toggle="dropdown">

                    <i class="bi bi-person-circle fs-4 me-2"></i>

                    <span>{{ Auth::user()->name_eng }}</span>

                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow">

                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-2"></i> প্রোফাইল
                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> লগআউট
                            </button>

                        </form>

                    </li>

                </ul>

            </li>

        </ul>

    </div>

</nav>
