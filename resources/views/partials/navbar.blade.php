<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">Inventory Management</a>

        <div class="ms-auto menu-items">
            
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
            @endguest

            
            @auth
                <div class="d-flex align-items-center">

                    {{-- Notifications for admin --}}
                    @if(auth()->user()->role->slug === 'admin')
                        <div class="dropdown me-3 position-relative d-none d-lg-block">
                            <a href="#" class="btn btn-outline-light dropdown-toggle"
                            id="NotificationDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                                <i class="bi bi-bell me-1"></i> Notifications

                                @if(auth()->user()->unreadNotifications()->count())
                                    <span class="badge bg-danger position-absolute top-4 start-100 translate-middle">
                                        {{ auth()->user()->unreadNotifications()->count() }}
                                    </span>
                                @endif
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow"
                                aria-labelledby="NotificationDropdown"
                                style="min-width: 280px; max-height: 300px; overflow-y: auto;">
                                
                                @forelse(auth()->user()->unreadNotifications as $notification)
                                    <li>
                                        <a href="{{ route('notifications.read', $notification->id) }}" class="dropdown-item small">
                                            {{ $notification->data['message'] }}
                                        </a>
                                    </li>
                                @empty
                                    <li>
                                        <span class="dropdown-item text-muted">
                                            No new notifications
                                        </span>
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    @endif

                    <div class="dropdown d-none d-lg-block">
                        <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i>
                            <span class="d-none d-lg-inline">
                                {{ auth()->user()->name }}
                            </span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('change-password') }}">
                                    <i class="bi bi-key me-2"></i> Change Password
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <button class="btn btn-outline-light d-lg-none" id="sidebarToggle">
                    ☰
                </button>

            @endauth
        </div>
    </div>
</nav>

@push('sidebar-script')
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
        document.querySelector('.sidebar').classList.toggle('show');
    });
</script>
@endpush
