<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-bottom d-lg-none d-xl-none bottom-menu-navigation">
    <div class="d-flex justify-content-around w-100">
        <a class="nav-link" href="{{ route('frontpage.scheduleDoctor') }}"
            style="font-size: 0.9em;">
            <i class="ri-user-search-line"></i>
             @lang('messages.find_doctor')
        </a>
        <a class="nav-link" href="{{ route('frontpage.appointmentBook') }}"
            style="font-size: 1em;">
            <i class="ri-calendar-check-line"></i>
            @lang('messages.make_an_appointment')
        </a>
    </div>
</nav>
