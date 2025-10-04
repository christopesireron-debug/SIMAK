<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/dashboard" class="app-brand-link">
            {{-- <img src="/logo.png" alt="Logo" width="60px"> --}}
            <span class="app-brand-text demo menu-text fw-bold">SIMAK</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item active">
            <a href="/dashboard" class="menu-link">
                <i class="menu-icon tf-icons ti ti-layout-dashboard"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <!-- Main Menu -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Data Master</span>
        </li>

        <li class="menu-item">
            <a href="{{ url('nama-program') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-list-details"></i>
                <div>Program</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ url('kas-gereja') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-currency-dollar"></i>
                <div>Sumber Dana</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ url('bidang') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-hierarchy-2"></i>
                <div>Bidang</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Menu Utama</span>
        </li>

        <li class="menu-item">
            <a href="{{ url('galeri') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-photo"></i>
                <div>Galeri</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{ url('perencanaan-program') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-notebook"></i>
                <div>Perencanaan</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{ url('penganggaran') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-wallet"></i>
                <div>Penganggaran</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{ url('penganggaran-realisasi') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-checklist"></i>
                <div>Realisasi</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Laporan</span>
        </li>

        <li class="menu-item">
            <a href="{{ url('laporan') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-file-report"></i>
                <div>Laporan</div>
            </a>
        </li>
        <li class="menu-item">
    <a href="#"
       class="menu-link"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="menu-icon tf-icons ti ti-logout"></i>
        <div>Logout</div>
    </a>
</li>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>


    </ul>
</aside>
