<style>
    /* সাইডবার মেনু এবং ট্রানজিশন */
    #sidebarMenu {
        min-height: 100vh;
        background: #1a1d20;
        transition: all 0.3s;
        border-right: 1px solid rgba(255, 255, 255, 0.05);
    }

    .sidebar-sticky {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
    }

    /* কাস্টম লিঙ্ক স্টাইল */
    .custom-link {
        color: rgba(255, 255, 255, 0.7) !important;
        padding: 10px 15px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        transition: all 0.25s ease;
        font-weight: 500;
        font-size: 0.9rem;
        text-decoration: none;
        margin-bottom: 2px;
    }

    .custom-link i:first-child {
        font-size: 1.1rem;
        width: 25px;
        text-align: center;
    }

    .custom-link:hover {
        background: rgba(46, 204, 113, 0.1);
        color: #2ecc71 !important;
        padding-left: 20px;
    }

    .custom-link.active {
        background: #2ecc71;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
    }

    /* ড্রপডাউন সাব-মেনু স্টাইল */
    .shadow-inner {
        box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.3);
        margin: 5px 0 10px 15px !important;
        border-left: 2px solid rgba(46, 204, 113, 0.3);
        list-style: none;
        padding-left: 0;
    }

    .nav-link.small {
        transition: 0.3s;
        padding: 8px 15px !important;
        font-size: 0.85rem;
    }

    .nav-link.small:hover {
        color: #2ecc71 !important;
        transform: translateX(5px);
    }

    /* আইকন রোটেশন */
    .nav-link[aria-expanded="true"] .transition-icon {
        transform: rotate(180deg);
    }

    .transition-icon {
        transition: transform 0.3s ease;
    }

    /* Group Label */
    .nav-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.4);
        margin: 15px 0 10px 5px;
        font-weight: 700;
    }

    .smart-link {
        position: relative;
        display: flex;
        align-items: center;
        padding: 10px 15px;
        color: rgba(255, 255, 255, 0.7) !important;
        text-decoration: none;
        transition: all 0.25s ease;
        border-radius: 8px;
        font-size: 0.85rem;
    }

    .smart-link:hover {
        background-color: rgba(13, 110, 253, 0.1) !important;
        color: #0d6efd !important;
    }

    .smart-link.active {
        background: hsla(220, 3%, 80%, 0.12) !important;
        color: #0d6efd !important;
        font-weight: 600;
    }

    /* প্রোফাইল একশন */
    .action-zone {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 20px;
    }

    .btn-smart-profile {
        background: #4a4a4a;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        text-decoration: none;
    }

    .btn-smart-locked {
        background: rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 10px;
        width: 100%;
        text-align: center;
    }

    .logout-btn {
        background: rgba(220, 53, 69, 0.05);
        border: 1px solid rgba(220, 53, 69, 0.2);
        color: #ff6b6b;
        padding: 10px;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.3s;
    }

    .logout-btn:hover {
        background: #dc3545;
        color: white;
    }

    .sidebar-sticky::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-sticky::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }
</style>

<nav class="col-md-3 col-lg-2 d-md-block sidebar" id="sidebarMenu">
    <div class="sidebar-sticky pt-4 px-3">
        <ul class="nav flex-column gap-1">

            {{-- Dashboard Link --}}
            @role('admin|employee|userdashboard|stuff|Ictadmin')
                <li class="nav-item">
                    <a class="nav-link custom-link {{ Request::is('dashboard*') ? 'active' : '' }}"
                        href="{{ route('dashboardView') }}">
                        <i class="bi bi-speedometer2 me-2"></i>
                        <span>ড্যাশবোর্ড</span>
                    </a>
                </li>
            @endrole

            {{-- Stuff Specific Menu --}}
            @role('stuff')
                @php
                    $hasInformation = auth()->user()->exists();
                @endphp

                {{-- ১. ব্যক্তিগত ও পারিবারিক তথ্য --}}
                <li class="nav-item">
                    {{-- মেইন বাটন: এখানে ওই ড্রপডাউনের সব রাউটের নাম বা প্যাটার্ন চেক করা হয়েছে --}}
                    <a class="nav-link smart-link {{ Request::is('*personal*', '*present-address*', '*family*', '*children*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#personalSubMenu" role="button"
                        aria-expanded="{{ Request::is('*personal*', '*present-address*', '*family*', '*children*') ? 'true' : 'false' }}">

                        <i class="bi bi-person-vcard me-2"></i>
                        <span>ব্যক্তিগত ও পারিবারিক তথ্য</span>
                        <i class="bi bi-chevron-down ms-auto transition-icon"></i>
                    </a>

                    {{-- কোলাপস ডিভ: কন্ডিশন মিলে গেলে 'show' ক্লাস থাকবে --}}
                    <div class="collapse {{ Request::is('*personal*', '*present-address*', '*family*', '*children*') ? 'show' : '' }}"
                        id="personalSubMenu">
                        <ul class="nav flex-column shadow-inner">

                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('employee.job.personal-info.create') ? 'active' : '' }}"
                                    href="{{ route('employee.job.personal-info.create') }}">
                                    <i class="bi bi-plus-circle me-2"></i>ব্যক্তিগত তথ্য
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('stuff.present.address.create') ? 'active' : '' }}"
                                    href="{{ route('stuff.present.address.create') }}">
                                    <i class="bi bi-plus-circle me-2"></i>বর্তমান ঠিকানা
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('employee.job.family-info.create') ? 'active' : '' }}"
                                    href="{{ route('employee.job.family-info.create') }}">
                                    <i class="bi bi-plus-circle me-2"></i>বিবাহ সম্পর্কিত
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('employee.job.children-info.create') ? 'active' : '' }}"
                                    href="{{ route('employee.job.children-info.create') }}">
                                    <i class="bi bi-plus-circle me-2"></i>সন্তান সম্পর্কিত
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                {{-- ২. চাকরি সম্পর্কিত তথ্য (৩টি আইটেম) --}}
                <li class="nav-item">
                    <a class="nav-link smart-link {{ Request::is('*job/basic*', '*job/positions*', '*job/promotions*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#jobSubMenu" role="button"
                        aria-expanded="{{ Request::is('*job/basic*', '*job/positions*', '*job/promotions*') ? 'true' : 'false' }}">
                        <i class="bi bi-briefcase me-2"></i>
                        <span>চাকরি সম্পর্কিত তথ্য</span>
                        <i class="bi bi-chevron-down ms-auto transition-icon"></i>
                    </a>

                    <div class="collapse {{ Request::is('*job/basic*', '*job/positions*', '*job/promotions*') ? 'show' : '' }}"
                        id="jobSubMenu">
                        <ul class="nav flex-column shadow-inner">
                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('employee.job.basic.create') ? 'active' : '' }}"
                                    href="{{ route('employee.job.basic.create') }}">
                                    <i class="bi bi-plus-circle me-2"></i>মৌলিক তথ্য
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('employee.job.positions.create') ? 'active' : '' }}"
                                    href="{{ route('employee.job.positions.create', Auth::id()) }}">
                                    <i class="bi bi-plus-circle me-2"></i>পদায়নের তথ্য
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('employee.job.promotions.create') ? 'active' : '' }}"
                                    href="{{ route('employee.job.promotions.create', Auth::id()) }}">
                                    <i class="bi bi-plus-circle me-2"></i>পদোন্নতির তথ্য
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- ৩. চাকরি সম্পর্কিত অন্যান্য তথ্য (নতুন ড্রপডাউন - ৩টি আইটেম) --}}
                <li class="nav-item">
                    <a class="nav-link smart-link {{ Request::is('*higher-scale*', '*leave*', '*job/edit*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#jobOtherSubMenu" role="button"
                        aria-expanded="{{ Request::is('*higher-scale*', '*leave*', '*job/edit*') ? 'true' : 'false' }}">
                        <i class="bi bi-clipboard-check me-2"></i>
                        <span>চাকরি সম্পর্কিত অন্যান্য তথ্য</span>
                        <i class="bi bi-chevron-down ms-auto transition-icon"></i>
                    </a>

                    <div class="collapse {{ Request::is('*higher-scale*', '*leave*', '*job/edit*') ? 'show' : '' }}"
                        id="jobOtherSubMenu">
                        <ul class="nav flex-column shadow-inner">
                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('employee.job.higher-scale.create') ? 'active' : '' }}"
                                    href="{{ route('employee.job.higher-scale.create', Auth::id()) }}">
                                    <i class="bi bi-plus-circle me-2"></i>উচ্চতর স্কেল
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('employee.job.leave.create') ? 'active' : '' }}"
                                    href="{{ route('employee.job.leave.create', Auth::id()) }}">
                                    <i class="bi bi-plus-circle me-2"></i>ছুটি সংক্রান্ত
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                {{-- ৪. ব্যাংক ও আর্থিক তথ্য --}}
                <li class="nav-item">
                    <a class="nav-link smart-link {{ Request::is('*bank*') ? 'active' : '' }}" data-bs-toggle="collapse"
                        href="#bankSubMenu" role="button" aria-expanded="{{ Request::is('*bank*') ? 'true' : 'false' }}">
                        <i class="bi bi-bank me-2"></i>
                        <span>ব্যাংক ও আর্থিক তথ্য</span>
                        <i class="bi bi-chevron-down ms-auto transition-icon"></i>
                    </a>

                    <div class="collapse {{ Request::is('*bank*') ? 'show' : '' }}" id="bankSubMenu">
                        <ul class="nav flex-column shadow-inner">
                            <li class="nav-item">
                                <a class="nav-link small smart-link {{ Request::routeIs('NormalUser.bankInfoFormCreate') ? 'active' : '' }}"
                                    href="{{ route('NormalUser.bankInfoFormCreate') }}">
                                    <i class="bi bi-plus-circle me-2"></i>তথ্য যোগ করুন
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <li class="nav-item action-zone mt-3">
                    <a href="{{ route('NormalUser.Profile') }}" class="btn-smart-profile">
                        <i class="bi bi-person-circle"></i>
                        <span>সকল তথ্য</span>
                    </a>
                </li>
                {{-- Profile Action Zone --}}
            @endrole


            {{-- Locked Account Notice for Stuff without Employee Info --}}
            {{-- Admin/Employee Management --}}
            @role('Ictadmin')
                <div class="nav-label">প্রশাসনিক প্যানেল</div>
                <li class="nav-item">
                    <a class="nav-link custom-link {{ Request::is('admin/users*') ? 'active' : '' }}"
                        href="{{ url('admin/users') }}">
                        <i class="bi bi-people me-2"></i>
                        <span>ইউজার ম্যানেজমেন্ট</span>
                    </a>
                </li>
            @endrole

            @role('admin|Ictadmin|employee')
                <li class="nav-item">
                    <a class="nav-link custom-link {{ Request::is('employees*') ? 'active' : '' }}"
                        href="{{ route('stuff.list.index') }}">
                        <i class="bi bi-list-ul me-2"></i>
                        <span> খসড়া কর্মচারীর তালিকা</span>
                    </a>
                </li>
            @endrole
            @role('admin|Ictadmin|employee')
                <li class="nav-item">
                    <a class="nav-link custom-link {{ Request::is('employees*') ? 'active' : '' }}"
                        href="{{ route('stuff.list.final') }}">
                        <i class="bi bi-list-ul me-2"></i>
                        <span>চুড়ান্ত কর্মচারীর তালিকা</span>
                    </a>
                </li>
            @endrole
            @role('admin|Ictadmin')
                <li class="nav-item">
                    <a class="nav-link custom-link {{ Request::is('employees*') ? 'active' : '' }}"
                        href="{{ route('admin.settings') }}">
                        <i class="bi bi-calendar-range"></i>
                        <span>সময় সীমা নির্ধারণ</span>
                    </a>
                </li>
            @endrole
            @role('Ictadmin')
                <li class="nav-item">
                    <a class="nav-link custom-link {{ Request::is('employees*') ? 'active' : '' }}"
                        href="{{ route('sections.index') }}">
                        <i class="bi bi-building"></i>
                        <span>শাখা সম্পাদনা</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link custom-link {{ Request::is('employees*') ? 'active' : '' }}"
                        href="{{ route('pay-scales.index') }}">
                        <i class="bi bi-cash-stack"></i>
                        <span>পে-স্কেল সম্পাদনা</span>
                    </a>
                </li>
            @endrole

            {{-- Logout --}}

        </ul>
    </div>
</nav>
