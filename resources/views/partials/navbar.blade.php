@php
    $isStaff = auth()->check() && auth()->user()->isStaff();
@endphp
<nav class="navbar navbar-expand-lg navbar-kk">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2"
           href="{{ $isStaff ? route('dashboard') : route('home') }}">
            <span class="brand-mark">K</span> KursusKu
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                @if ($isStaff)
                    {{-- Menu STAFF. "Akun Staff" hanya muncul untuk Admin. --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Course</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('participants.*') ? 'active' : '' }}" href="{{ route('participants.index') }}">Participant</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}" href="{{ route('enrollments.index') }}">Enrollment</a>
                    </li>
                    @can('admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}" href="{{ route('staff.index') }}">Akun Staff</a>
                        </li>
                    @endcan
                @else
                    {{-- Menu PUBLIK / Visitor --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('registration.*') ? 'active' : '' }}" href="{{ route('registration.create') }}">Daftar Kursus</a>
                    </li>
                @endif

                {{-- Login / menu akun --}}
                @include('partials.auth-menu')
            </ul>
        </div>
    </div>
</nav>
