<aside class="sidebar sidebar-left">
    <div class="sidebar-content">
        <div class="aside-toolbar">
            <ul class="site-logo">
                <li>
                    <!-- START LOGO -->
                    <a href="{{ route('home') }}">
                        <div class="logo">
                            <img src="{{ asset('assets/adminpage/img/logo-pluit.png') }}" alt="" id="logo" style="margin-left: -1.5em;">
                        </div>
                    </a>
                    <!-- END LOGO -->
                </li>
            </ul>
        </div>
        <nav class="main-menu">
            <ul class="nav metismenu">
                @role('superadmin')
                    <li class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <a href="{{ route('users.index') }}">
                            <i class="la la-user"></i><span>User</span>
                        </a>
                    </li>
                @endrole

                @role('superadmin|frontoffice')
                    <li class="{{ request()->routeIs('book-appointments.*') ? 'active' : '' }}">
                        <a href="{{ route('book-appointments.index') }}">
                            <i class="zmdi zmdi-assignment zmdi-hc-fw"></i><span>Appointment</span>
                        </a>
                    </li>
                @endrole

                @role('superadmin|doctor|nurse')
                    @php
                        $isMcuActive = request()->routeIs('mcu-records.*')
                            || request()->routeIs('mcu-suggestions.*')
                            || request()->routeIs('mcu-company.*')
                            || request()->routeIs('mcu-packages.*');
                    @endphp

                    <li class="nav-dropdown {{ $isMcuActive ? 'active' : '' }}">
                        <a class="has-arrow" href="#" aria-expanded="{{ $isMcuActive ? 'true' : 'false' }}">
                            <i class="la la-heartbeat"></i><span>MCU</span>
                        </a>

                        <ul class="collapse nav-sub {{ $isMcuActive ? 'show' : '' }}" aria-expanded="{{ $isMcuActive ? 'true' : 'false' }}">
                            {{-- ==========================
                                INPUT MCU (superadmin, doctor, nurse)
                            ========================== --}}
                            @role('superadmin|doctor|nurse')
                                <li class="{{ request()->routeIs('mcu-records.index') ? 'active' : '' }}">
                                    <a href="{{ route('mcu-records.index') }}"><span>Input MCU</span></a>
                                </li>
                            @endrole

                            {{-- ==========================
                                MENU KHUSUS SUPERADMIN
                            ========================== --}}
                            @role('superadmin')
                                <li class="{{ request()->routeIs('mcu-suggestions.*') ? 'active' : '' }}">
                                    <a href="{{ route('mcu-suggestions.index') }}"><span>Suggestion</span></a>
                                </li>

                                <li class="{{ request()->routeIs('mcu-company.*') ? 'active' : '' }}">
                                    <a href="{{ route('mcu-company.index') }}"><span>Companies</span></a>
                                </li>

                                <li class="{{ request()->routeIs('mcu-packages.*') ? 'active' : '' }}">
                                    <a href="{{ route('mcu-packages.index') }}"><span>Package</span></a>
                                </li>

                                <li class="{{ request()->routeIs('mcu-records.import-page') ? 'active' : '' }}">
                                    <a href="{{ route('mcu-records.import-page') }}"><span>Import</span></a>
                                </li>
                            @endrole
                        </ul>
                    </li>
                @endrole

                @role('superadmin|marketing')
                    <li class="{{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                        <a href="{{ route('doctors.index') }}">
                            <i class="la la-stethoscope"></i><span>Doctor</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('doctor-leaves.*') ? 'active' : '' }}">
                        <a href="{{ route('doctor-leaves.index') }}">
                            <i class="zmdi zmdi-calendar-check zmdi-hc-fw"></i><span>Doctor's leave</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('articles.*') ? 'active' : '' }}">
                        <a href="{{ route('articles.index') }}">
                            <i class="la la-pencil"></i><span>Article</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('medical-specialties.*') ? 'active' : '' }}">
                        <a href="{{ route('medical-specialties.index') }}">
                            <i class="la la-user-md"></i><span>Medical Specialty</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('sliders.*') ? 'active' : '' }}">
                        <a href="{{ route('sliders.index') }}">
                            <i class="zmdi zmdi-collection-image-o zmdi-hc-fw"></i><span>Sliders</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('service-centers.*') ? 'active' : '' }}">
                        <a href="{{ route('service-centers.index') }}">
                            <i class="la la-tasks"></i><span>Service Centers</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('testimonials.*') ? 'active' : '' }}">
                        <a href="{{ route('testimonials.index') }}">
                            <i class="zmdi zmdi-comment-image zmdi-hc-fw"></i><span>Testimonial</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('patient-questions.*') ? 'active' : '' }}">
                        <a href="{{ route('patient-questions.index') }}">
                            <i class="la la-question"></i><span>Patient Questions</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('holidays.*') ? 'active' : '' }}">
                        <a href="{{ route('holidays.index') }}">
                            <i class="la la-space-shuttle"></i><span>National Holiday</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('partners.*') ? 'active' : '' }}">
                        <a href="{{ route('partners.index') }}">
                            <i class="la la-users"></i><span>Partners</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('promotions.*') ? 'active' : '' }}">
                        <a href="{{ route('promotions.index') }}">
                            <i class="zmdi zmdi-mail-send zmdi-hc-fw"></i><span>Promotions</span>
                        </a>
                    </li>

                    @php
                        $isLogDashboardActive = request()->routeIs('log-dashboard.*');
                    @endphp

                    <li class="nav-dropdown {{ $isLogDashboardActive ? 'active' : '' }}">
                        <a class="has-arrow" href="#" aria-expanded="{{ $isLogDashboardActive ? 'true' : 'false' }}">
                            <i class="la la-file-code-o"></i><span>Log Viewer</span>
                        </a>
                        <ul class="collapse nav-sub {{ $isLogDashboardActive ? 'show' : '' }}" aria-expanded="{{ $isLogDashboardActive ? 'true' : 'false' }}">
                            <li class="{{ request()->routeIs('log-dashboard.*') ? 'active' : '' }}">
                                <a href="{{ route('log-dashboard.index') }}"><span>CMS Log</span></a>
                            </li>
                            <li class="{{ request()->routeIs('log-dashboard.*') ? 'active' : '' }}">
                                <a href="{{ route('log-dashboard.api.index') }}"><span>API Log</span></a>
                            </li>
                        </ul>
                    </li>

                    @php
                        $isSettingActive = request()->routeIs('settings.meta-seo.*');
                    @endphp

                    <li class="nav-dropdown {{ $isSettingActive ? 'active' : '' }}">
                        <a class="has-arrow" href="#" aria-expanded="{{ $isSettingActive ? 'true' : 'false' }}">
                            <i class="la la-cog"></i><span>Setting</span>
                        </a>
                        <ul class="collapse nav-sub {{ $isSettingActive ? 'show' : '' }}" aria-expanded="{{ $isSettingActive ? 'true' : 'false' }}">
                            <li class="{{ request()->routeIs('settings.meta-seo.*') ? 'active' : '' }}">
                                <a href="{{ route('settings.meta-seo.index') }}"><span>Meta SEO</span></a>
                            </li>
                        </ul>
                    </li>
                @endrole

                @role('superadmin')
                    <li class="{{ request()->routeIs('composer.*') ? 'active' : '' }}">
                        <a href="{{ route('composer.index') }}">
                            <i class="la la-terminal"></i><span>Terminal</span>
                        </a>
                    </li>
                @endrole
            </ul>
        </nav>
    </div>
</aside>
