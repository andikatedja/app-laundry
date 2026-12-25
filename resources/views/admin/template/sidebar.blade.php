<div class="sidebar-wrapper">
    <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.index') }}"
                    class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-gauge-high"></i>
                    <p>Dashboard</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.transactions.create') }}"
                    class="nav-link {{ request()->routeIs('admin.transactions.create') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-file-invoice"></i>
                    <p>Input Transaksi</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.transactions.index') }}"
                    class="nav-link {{ request()->routeIs('admin.transactions.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-clock-rotate-left"></i>
                    <p>Riwayat Transaksi</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.price-lists.index') }}"
                    class="nav-link {{ request()->routeIs('admin.price-lists.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-list"></i>
                    <p>Daftar Harga</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.members.index') }}"
                    class="nav-link {{ request()->routeIs('admin.members*') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-users"></i>
                    <p>Daftar Member</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.vouchers.index') }}"
                    class="nav-link {{ request()->routeIs('admin.vouchers.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-star"></i>
                    <p>Voucher</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.complaint-suggestions.index') }}"
                    class="nav-link {{ request()->routeIs('admin.complaint-suggestions.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-note-sticky"></i>
                    <p>Saran / Komplain</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.reports.index') }}"
                    class="nav-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-file-lines"></i>
                    <p>Laporan Keuangan</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('profile.index') }}"
                    class="nav-link {{ request()->routeIs('profile.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-user-pen"></i>
                    <p>Edit Profil</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="nav-icon fa-solid fa-right-from-bracket"></i>
                    <p>Logout</p>
                </a>
            </li>
        </ul>
    </nav>
</div>
