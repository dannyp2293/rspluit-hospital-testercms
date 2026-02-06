<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <!-- ================== GOOGLE FONTS ==================-->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500" rel="stylesheet">
    <!-- ======================= GLOBAL VENDOR STYLES ========================-->
    <link rel="stylesheet" href="{{ asset('assets/adminpage/css/vendor/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminpage/vendor/metismenu/dist/metisMenu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminpage/vendor/switchery-npm/index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminpage/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css') }}">
    <!-- ======================= LINE AWESOME ICONS ===========================-->
    <link rel="stylesheet" href="{{ asset('assets/adminpage/css/icons/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminpage/css/icons/simple-line-icons.css') }}">
    <!-- ======================= DRIP ICONS ===================================-->
    <link rel="stylesheet" href="{{ asset('assets/adminpage/css/icons/dripicons.min.css') }}">
    <!-- ======================= MATERIAL DESIGN ICONIC FONTS =================-->
    <link rel="stylesheet" href="{{ asset('assets/adminpage/css/icons/material-design-iconic-font.min.css') }}">
    <!-- ======================= PAGE VENDOR STYLES ===========================-->
    <link rel="stylesheet" href="{{ asset('assets/adminpage/vendor/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
    <!-- ======================= GLOBAL COMMON STYLES ============================-->
    <link rel="stylesheet" href="{{ asset('assets/adminpage/css/common/main.bundle.css') }}">
    <!-- ======================= LAYOUT TYPE ===========================-->
    <link rel="stylesheet" href="{{ asset('assets/adminpage/css/layouts/vertical/core/main.css') }}">
    <!-- ======================= MENU TYPE ===========================-->
    <link rel="stylesheet" href="{{ asset('assets/adminpage/css/layouts/vertical/menu-type/compact.css') }}">
    <!-- ======================= THEME COLOR STYLES ===========================-->
    <link rel="stylesheet" href="{{ asset('assets/adminpage/css/layouts/vertical/themes/theme-a.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/adminpage/vendor/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/adminpage/vendor/select2/select2.min.css') }}">

    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.1.0/ckeditor5.css" />
    <link rel="stylesheet" href="https://cdn.ckbox.io/ckbox/2.6.1/styles/themes/lark.css">

    @stack('style-css')
</head>

<body class="compact-menu">
    <!-- START APP WRAPPER -->
    <div id="app">
        <!-- START MENU SIDEBAR WRAPPER -->
        @include('layouts.include.adminpage.menu')
        <!-- END MENU SIDEBAR WRAPPER -->

        <div class="content-wrapper">
            <!-- START LOGO WRAPPER -->
            <nav class="top-toolbar navbar navbar-mobile navbar-tablet">
                <ul class="navbar-nav nav-left">
					<li class="nav-item">
						<a href="javascript:void(0)" data-toggle-state="aside-left-open">
							<i class="icon dripicons-align-left"></i>
						</a>
					</li>
				</ul>
                <ul class="navbar-nav nav-center site-logo">
                    <li>
                        <a href="{{ url('/') }}">
                            <div class="logo_mobile">
                                <img src="{{ asset('assets/adminpage/img/logo-pluit.png') }}" alt="" id="logo" style="margin-left: -1.5em; width: 5em;">
                            </div>
                            <span class="brand-text">{{ env('APP_NAME') }}</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav nav-right">
                    <li class="nav-item">
                        <a href="javascript:void(0)" data-toggle-state="mobile-topbar-toggle">
                            <i class="icon dripicons-dots-3 rotate-90"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- END LOGO WRAPPER -->
            <!-- START TOP TOOLBAR WRAPPER -->
            <nav class="top-toolbar navbar navbar-desktop flex-nowrap">
                <!-- START RIGHT TOOLBAR ICON MENUS -->
                <ul class="navbar-nav nav-right">
                    <li class="nav-item">
                        {{-- <a href="javascript:void(0)" class="open-search-button" data-q-action="open-site-search">
                            <i class="icon dripicons-search"></i>
                        </a> --}}

                        <a href="{{ route('frontpage.home') }}" data-toggle="tooltip" data-placement="bottom" title="Go To Homepage">
                           <i class="la la-home"></i>
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link nav-pill user-avatar" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            <img src="{{ asset('assets/adminpage/img/avatars/1.jpg') }}" class="w-35 rounded-circle" alt="Albert Einstein">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-accout">
                            <div class="dropdown-header pb-3">
                                <div class="media d-user">
                                    <img class="align-self-center mr-3 w-40 rounded-circle"
                                        src="{{ asset('assets/adminpage/img/avatars/1.jpg') }}" alt="Albert Einstein">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">{{ optional(auth()->user())->name ?? '—' }}</h5>
                                        <span>{{ optional(auth()->user())->email ?? '—' }}</span>
                                    </div>
                                </div>
                            </div>
                            <a class="dropdown-item" href="{{ route('users.changePassword') }}">
                                <i class="zmdi zmdi-lock-open zmdi-hc-fw"></i> Change Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();">
                                <i class="icon dripicons-lock-open"></i>
                                Sign Out
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
                <!-- END RIGHT TOOLBAR ICON MENUS -->
                <!--START TOP TOOLBAR SEARCH -->
                <form role="search" action="pages.search.html" class="navbar-form">
                    <div class="form-group">
                        <input type="text" placeholder="Search and press enter..." class="form-control navbar-search"
                            autocomplete="off">
                        <i data-q-action="close-site-search" class="icon dripicons-cross close-search"></i>
                    </div>
                    <button type="submit" class="d-none">Submit</button>
                </form>
                <!--END TOP TOOLBAR SEARCH -->
            </nav>
            <!-- END TOP TOOLBAR WRAPPER -->
            <div class="content">
