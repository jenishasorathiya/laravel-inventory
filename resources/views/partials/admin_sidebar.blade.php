<aside class="sidebar">
    <ul class="sidebar-menu">
        <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <a href="/admin/dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="{{ request()->is('products*') ? 'active' : '' }}">
            <a href="/products">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>
        </li>

        <li class="{{ request()->is('categories*') ? 'active' : '' }}">
            <a href="/categories">
                <i class="bi bi-folder"></i>
                <span>Categories</span>
            </a>
        </li>

        <li class="{{ request()->is('orders*') ? 'active' : '' }}">
            <a href="/orders">
                <i class="bi bi-receipt"></i>
                <span>Orders</span>
            </a>
        </li>

        <li class="{{ request()->is('stocks*') ? 'active' : '' }}">
            <a href="/stocks">
                <i class="bi bi-layers"></i>
                <span>Stocks</span>
            </a>
        </li>

        <li class="{{ request()->is('reports*') ? 'active' : '' }}">
            <a href="/reports">
                <i class="bi bi-bar-chart-line"></i>
                <span>Reports</span>
            </a>
        </li>

        <li class="{{ request()->is('users*') ? 'active' : '' }}">
            <a href="/users">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
        </li>

        <li class="nav-item d-block d-lg-none">
            <a class="nav-link d-flex justify-content-between align-items-center
                {{ request()->is('notifications*') ? 'active' : '' }}"
                data-bs-toggle="collapse"
                href="#notificationMenu"
                role="button"
                aria-expanded="false">

                <span>
                    <i class="bi bi-bell me-2"></i>
                    Notifications
                </span>

                @if(auth()->user()->unreadNotifications->count())
                    <span class="badge bg-danger rounded-pill">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif
            </a>

            <div class="collapse" id="notificationMenu">
                <ul class="notification-list nav flex-column ms-3 mt-2">
                    @forelse(auth()->user()->unreadNotifications as $notification)
                        <li class="nav-item">
                            <a href="{{ route('notifications.read', $notification->id) }}"
                            class="nav-link small text-light notification-item">
                                {{ $notification->data['message'] }}
                            </a>
                        </li>
                    @empty
                        <li class="nav-item">
                            <span class="nav-link small text-muted">
                                No new notifications
                            </span>
                        </li>
                    @endforelse

                </ul>
            </div>
        </li>


        <li class="{{ request()->is('change-password*') ? 'active' : '' }} d-block d-lg-none">
            <a href="/change-password">
                <i class="bi bi-key"></i>
                <span>Change Password</span>
            </a>
        </li>

        <li class="d-block d-lg-none">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i> 
                    <span> Logout </span>
                </button>
            </form>
        </li>
    </ul>
</aside>

