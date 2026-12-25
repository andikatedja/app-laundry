<div class="sidebar-wrapper">
    <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column">
            <li class="nav-item">
                <a href="{{ route('member.index') }}"
                    class="nav-link {{ request()->routeIs('member.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-gauge-high"></i>
                    <p>Beranda</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('member.price_lists.index') }}"
                    class="nav-link {{ request()->routeIs('member.price_lists.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-list"></i>
                    <p>Daftar Harga</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('member.transactions.index') }}"
                    class="nav-link {{ request()->routeIs('member.transactions*') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-clock-rotate-left"></i>
                    <p>Riwayat Transaksi</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('member.points.index') }}"
                    class="nav-link {{ request()->routeIs('member.points.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-star"></i>
                    <p>Tukar Poin</p>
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
                <a href="{{ route('member.complaints.index') }}"
                    class="nav-link {{ request()->routeIs('member.complaints.index') ? 'active' : '' }}">
                    <i class="nav-icon fa-solid fa-note-sticky"></i>
                    <p>Saran / Komplain</p>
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
