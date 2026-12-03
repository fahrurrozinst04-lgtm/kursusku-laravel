{{-- Item menu Login / akun untuk navbar. --}}
@auth
    <li class="nav-item dropdown ms-lg-2">
        <a class="user-chip text-decoration-none text-dark dropdown-toggle" href="#" role="button"
           data-bs-toggle="dropdown" aria-expanded="false">
            <span class="initial">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <span>{{ auth()->user()->name }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><span class="dropdown-item-text small text-muted">Role: <strong>{{ strtoupper(auth()->user()->role) }}</strong></span></li>
            <li><a class="dropdown-item" href="{{ route('profile.show') }}">Profil Saya</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                </form>
            </li>
        </ul>
    </li>
@else
    <li class="nav-item"><a class="btn btn-sm btn-success ms-lg-2" href="{{ route('login') }}">Login Staff</a></li>
@endauth
