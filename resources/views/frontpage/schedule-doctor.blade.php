@extends('layouts.base-frontpage')
@push('style-css')
    <style>
        .select2-container--default .select2-selection--single {
            padding-left: 1em;
            padding-bottom: 3.5em;
            background-color: #F5F7FA !important;
            border-radius: 10px !important;
            color: #555555 !important;
            border: 0 !important;
            word-wrap: normal !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #444 !important;
            line-height: 57px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            padding: 28px 26px !important;
            background-image: url(/assets/frontpage/img/icons/down-arrow-1.svg) !important;
            background-size: 12px !important;
            background-repeat: no-repeat !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-position: calc(100% - 18px) 50% !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            display: none !important;
        }

        .select2-results__option[aria-selected] {
            cursor: pointer !important;
            color: #444 !important;
        }
    </style>
@endpush
@section('title', 'Jadwal Dokter')
@section('content')
    <!-- Breadcrumb Section Start -->
    <div class="breadcrumb-area bg-ash">
        <div class="breadcrumb-wrap bg-f bg-3 position-relative z-1 round-20"
            style="background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-search-doctor.jpg') }}')">
            <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape"
                class="br-shape-one position-absolute z-1 bounce">
            <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-2.png') }}" alt="Shape"
                class="br-shape-two position-absolute z-1 rotate">
            <div class="container">
                <h2 class="section-title fw-bold text-white text-center mb-13">
                    <span class="breadcrumb-area-style">@lang('messages.find_doctor')</span>
                </h2>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Doctor Search Section Start -->
    <div class="container style-one pt-120 pb-90">
        <div class="filter-box style-one round-20">
            <h6 class="fw-extrabold mb-13">@lang('messages.search_by_name')</h6>
            <form action="{{ route('frontpage.searchDoctor') }}" method="GET" class="form-wrapper">
                <div class="row">
                    <div class="col-xl-4 col-md-6">
                        <div class="form-group mb-25">
                            <input type="text" name="legal_name" id="legal_name" placeholder="@lang('messages.type_name')"
                                class="fs-xx-14 w-100 ht-56 round-10 bg-ash text-para border-0">
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="form-group mb-25">
                            <select name="medical_specialty" id="medical_specialty"
                                class="fs-xx-14 w-100 ht-56 round-10 bg-ash text-para border-0">
                                <option value="">@lang('messages.select_specialty')</option>
                                @foreach ($medicalSpecialities as $medicalSpeciality)
                                    <option value="{{ $medicalSpeciality->id }}">{{ $medicalSpeciality->name_id }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <button href="about.html"
                            class="btn style-two d-inline-block font-secondary fw-bold position-relative z-1 round-10">
                            <span>@lang('messages.search_now')
                                <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon"
                                    class="transition icon-left">
                            </span>
                            <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon"
                                class="transition icon-right">
                        </button>
                    </div>
                </div>
            </form>

            <div class="row mt-4">
                <h6 class="fw-extrabold mb-13">@lang('messages.search_by_alphabet')</h6>
                <div class="col-xl-12 col-md-12">
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'a') }}" class="btn btn-default">A</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'b') }}" class="btn btn-default">B</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'c') }}" class="btn btn-default">C</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'd') }}" class="btn btn-default">D</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'e') }}" class="btn btn-default">E</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'f') }}" class="btn btn-default">F</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'g') }}" class="btn btn-default">G</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'h') }}" class="btn btn-default">H</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'i') }}" class="btn btn-default">I</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'j') }}" class="btn btn-default">J</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'k') }}" class="btn btn-default">K</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'l') }}" class="btn btn-default">L</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'm') }}" class="btn btn-default">M</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'n') }}" class="btn btn-default">N</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'o') }}" class="btn btn-default">O</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'p') }}" class="btn btn-default">P</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'q') }}" class="btn btn-default">Q</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'r') }}" class="btn btn-default">R</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 's') }}" class="btn btn-default">S</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 't') }}" class="btn btn-default">T</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'u') }}" class="btn btn-default">U</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'v') }}" class="btn btn-default">V</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'w') }}" class="btn btn-default">W</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'x') }}" class="btn btn-default">X</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'y') }}" class="btn btn-default">Y</a>
                    <a href="{{ route('frontpage.searchDoctorByAlphabet', 'z') }}" class="btn btn-default">Z</a>
                </div>
            </div>
        </div>
        <div class="row justify-content-center pt-120">
            @foreach ($doctors as $doctor)
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 g-4">
                    <div class="doctor-card h-100 style-three mb-30 round-20 d-flex flex-column">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-4">
                                    <div class="doctor-image-container">
                                        <img src="{{ $doctor->getImage() }}" alt="Image" class="doctor-image">
                                    </div>
                                </div>
                                <div class="col-8">
                                    <div class="doctor-info">
                                        <div class="doctor-name">
                                            <h6 class="fw-extrabold"><a
                                                    href="{{ route('frontpage.detailDoctor', $doctor->slug) }}"
                                                    class="text-title hover-text-primary">{{ $doctor->full_name }}</a>
                                            </h6>
                                        </div>
                                        <div class="doctor-specialty">
                                            <span>{{ $doctor->specialty->name_id }}</span>
                                        </div>
                                        <div class="doctor-description">
                                            <span>
                                                <small>{{ $doctor->description }}</small>
                                            </span>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mt-3 text-center border-top pt-3">
                                @if ($doctor->isOnLeaveToday())
                                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-danger text-white shadow-sm" style="font-size: 0.85rem;">
                                        <i class="fas fa-user-slash fa-lg"></i>
                                        <strong>Dokter Sedang Cuti</strong>
                                    </div>
                                @else
                                    <a href="{{ route('frontpage.appointmentBook.withDoctor', $doctor->slug) }}"
                                        class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-sm">
                                        <i class="fas fa-calendar-check fa-lg"></i>
                                        <span>Buat Janji</span>
                                    </a>
                                @endif
                            </div>
                            <div class="row table-responsive mt-2 text-center divider-doctor-schedule-card"
                                style="padding: 0 10px 9px;">
                                <table class="table table-striped table-schedule-doctor">
                                    <thead>
                                        <tr>
                                            <th style="width:40%;">Hari</th>
                                            <th style="width:40%;">Jam</th>
                                            <th style="width:20%;">&nbsp;</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($doctor->schedules->where('is_active', true)->sortBy('order_no') as $schedule)
                                            <tr>
                                                <td style="width:40%;"><span>{{ $schedule->day_of_week }}</span></td>
                                                <td style="width:40%;">
                                                    @if ($schedule->is_open_ended)
                                                        <span>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                                            - Selesai</span>
                                                    @else
                                                        <span>
                                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                                            -
                                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td style="text-align:left">
                                                    @if ($schedule->note)
                                                        <span class="text-danger">*</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2"><span class="text-muted">Tidak ada jadwal</span></td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if ($doctor->schedules->whereNotNull('note')->count())
                                <div class="mt-2 text-muted text-danger" style="font-size:0.8em">
                                    @foreach ($doctor->schedules->whereNotNull('note')->unique('note') as $note)
                                        <div>{{ $note->note }}</div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <ul class="page-nav pagination justify-content-center mb-3">
        {{ $doctors->links() }}
    </ul>
    <!-- Doctor Search Section End -->
@endsection

@push('script-js')
    <script>
        $(document).ready(function() {
            $('#medical_specialty').select2();
        });
    </script>
@endpush
