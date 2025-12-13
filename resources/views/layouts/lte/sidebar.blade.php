<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    
    <div class="sidebar-brand">
        <a href="#" class="brand-link">
            <img src="{{ asset('assets/img/AdminLTELogo.png') }}" alt="RSHP Logo" class="brand-image opacity-75 shadow">
            
            <span class="brand-text fw-light">
                @if (session('user_role') == 1) RSHP Admin
                @elseif (session('user_role') == 4) Resepsionis
                @elseif (session('user_role') == 2) Dokter
                @elseif (session('user_role') == 3) Perawat
                @elseif (session('user_role') == 5) Pemilik
                @else RSHP System
                @endif
            </span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                
                @if (session('user_role') == 1)
                    <li class="nav-header">DASHBOARD</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    
                    <li class="nav-header">DATA USER & ROLE</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.user.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-people-fill"></i>
                            <p>Data User</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.role.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-shield-lock-fill"></i>
                            <p>Data Role</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA PEGAWAI</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.dokter.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-person-badge"></i>
                            <p>Data Dokter</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.perawat.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-person-badge-fill"></i>
                            <p>Data Perawat</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA PASIEN</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.pemilik.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-person-heart"></i>
                            <p>Data Pemilik</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.pet.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-tencent-qq"></i>
                            <p>Data Pet</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA MASTER</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.jenis-hewan.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-circle"></i> <p>Data Jenis Hewan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.ras-hewan.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-circle"></i> <p>Data Ras Hewan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.kategori.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-circle"></i> <p>Data Kategori</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.kategori-klinis.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-circle"></i> <p>Data Kategori Klinis</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.tindakan-terapi.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-circle"></i> <p>Data Tindakan Terapi</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA TRANSAKSI</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.temu-dokter.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-calendar-check"></i>
                            <p>Data Temu Dokter</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.rekam-medis.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-file-medical"></i>
                            <p>Data Rekam Medis</p>
                        </a>
                    </li>

                @elseif (session('user_role') == 4)
                    <li class="nav-header">DASHBOARD</li>
                    <li class="nav-item">
                        <a href="{{ route('resepsionis.dashboard.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-speedometer"></i> <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">JADWAL</li>
                    <li class="nav-item">
                        <a href="{{ route('resepsionis.temu-dokter.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-calendar-week"></i> <p>Temu Dokter</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA PASIEN</li>
                    <li class="nav-item">
                        <a href="{{ route('resepsionis.pemilik.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-person-heart"></i> <p>Data Pemilik</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('resepsionis.pet.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-tencent-qq"></i> <p>Data Pet</p>
                        </a>
                    </li>
                
                @elseif (session('user_role') == 2)
                    <li class="nav-header">DASHBOARD</li>
                    <li class="nav-item">
                        <a href="{{ route('dokter.dashboard.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-speedometer"></i> <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dokter.profil.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-person-circle"></i> <p>Profil</p>
                        </a>
                    </li>

                    <li class="nav-header">PEKERJAAN</li>
                    <li class="nav-item">
                        <a href="{{ route('dokter.temu-dokter.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-calendar-check"></i> <p>Jadwal Temu Dokter</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dokter.pet.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-journal-medical"></i> <p>Data Pasien & RM</p>
                        </a>
                    </li>

                @elseif (session('user_role') == 3)
                    <li class="nav-header">DASHBOARD</li>
                    <li class="nav-item">
                        <a href="{{ route('perawat.dashboard.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-speedometer"></i> <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('perawat.profil.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-person-circle"></i> <p>Profil</p>
                        </a>
                    </li>

                    <li class="nav-header">PEKERJAAN</li>
                    <li class="nav-item">
                        <a href="{{ route('perawat.temu-dokter.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-calendar-check"></i> <p>Jadwal Temu Dokter</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('perawat.pet.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-journal-medical"></i> <p>Data Pasien & RM</p>
                        </a>
                    </li>

                @elseif (session('user_role') == 5)
                    <li class="nav-header">DASHBOARD</li>
                    <li class="nav-item">
                        <a href="{{ route('pemilik.dashboard.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-speedometer"></i> <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">JADWAL SAYA</li>
                    <li class="nav-item">
                        <a href="{{ route('pemilik.temu-dokter.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-calendar-week"></i> <p>Jadwal Temu Dokter</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA SAYA</li>
                    <li class="nav-item">
                        <a href="{{ route('pemilik.profil.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-person-circle"></i> <p>Profil Saya</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pemilik.pet.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-tencent-qq"></i> <p>Hewan Saya</p>
                        </a>
                    </li>
                @endif
                
                <li class="nav-header">SYSTEM</li>
                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon bi bi-box-arrow-right"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>