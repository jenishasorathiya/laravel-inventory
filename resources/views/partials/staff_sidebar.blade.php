<aside class="sidebar">
    <ul class="sidebar-menu">
        <li class="{{ request()->is('staff/dashboard') ? 'active' : '' }}">
            <a href="/staff/dashboard">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>

        <li class="{{ request()->is('staff/orders*') ? 'active' : '' }}">
            <a href="/staff/orders">
                <i class="bi bi-receipt"></i> Orders
            </a>
        </li>

        <li class="{{ request()->is('staff/products*') ? 'active' : '' }}">
            <a href="/staff/products">
                <i class="bi bi-box-seam"></i> Products
            </a>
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
