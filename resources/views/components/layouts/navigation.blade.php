<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body>
    <div class="sidebar shadow-sm d-none d-lg-block">
        
        <a href="{{ url('/') }}" class="sidebar-brand">
            <img src="{{ asset('image/foto-2.png') }}" alt="Logo PT. Samudera Rejeki Perkasa" class="me-2 rounded-circle" style="width: 32px; height: 32px;">
            <span>PT SAMUDERA REJEKI PERKASA</span>
        </a>
        <ul class="nav nav-pills flex-column sidebar-nav">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="sidebar-link @if(request()->routeIs('dashboard')) active @endif">
                    <i class="bi bi-grid-fill"></i>
                    <span>{{ __('Dashboard') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('tentangkami.edit') }}" class="sidebar-link @if(request()->routeIs('tentangkami.*')) active @endif">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Edit Tentang Kami</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('perizinan.index') }}" class="sidebar-link @if(request()->routeIs('perizinan.*')) active @endif">
                    <i class="bi bi-shield-check"></i>
                    <span>Edit Perizinan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('libraries.index') }}" class="sidebar-link @if(request()->routeIs('libraries.*')) active @endif">
                    <i class="bi bi-collection-fill"></i>
                    <span>Edit Library</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('regulasi-manage.index') }}" class="sidebar-link @if(request()->routeIs('regulasi-manage.*')) active @endif">
                    <i class="bi bi-file-earmark-ruled-fill"></i>
                    <span>Edit Regulasi</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('sertifikasi-manage.index') }}" class="sidebar-link @if(request()->routeIs('sertifikasi-manage.*')) active @endif">
                    <i class="bi bi-patch-check-fill"></i>
                    <span>Edit Sertifikasi</span>
                </a>
            </li>
            
            @if(Auth::user()->usertype === 'admin')
            <li class="nav-item">
                <a href="{{ route('admin.register.create') }}" class="sidebar-link @if(request()->routeIs('admin.register.create')) active @endif">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>{{ __('Tambah Pengguna') }}</span>
                </a>
            </li>
            @endif
        </ul>

        <div class="dropdown user-profile">
            <a href="#" class="user-info-toggle dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=10b981&background=f0fdf4&font-size=0.4&bold=true" 
                     alt="avatar" class="rounded-circle me-3 user-avatar">

                <div class="d-flex flex-column">
                    <strong class="text-truncate" style="max-width: 150px;">{{ Auth::user()->name }}</strong>
                    <small class="text-muted">{{ Auth::user()->usertype }}</small>
                </div>
            </a>
            <ul class="dropdown-menu text-small shadow" aria-labelledby="dropdownUser">
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person-circle me-2"></i> {{ __('Profile') }}
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> {{ __('Log Out') }}
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <div class="offcanvas offcanvas-start bg-white d-lg-none" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
        <div class="offcanvas-header shadow-sm">
            <h5 class="offcanvas-title" id="sidebarOffcanvasLabel">
                <a href="{{ url('/') }}" class="sidebar-brand text-decoration-none text-dark d-flex align-items-center">
                    <img src="{{ asset('image/foto-2.png') }}" alt="Logo PT. Samudera Rejeki Perkasa" class="sidebar-logo-img me-2" style="width: 32px; height: 32px;">
                    <span class="fs-6 fw-bold">PT SAMUDERA REJEKI PERKASA</span>
                </a>
            </h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <ul class="nav nav-pills flex-column sidebar-nav">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="sidebar-link @if(request()->routeIs('dashboard')) active @endif">
                        <i class="bi bi-grid-fill"></i>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('tentangkami.edit') }}" class="sidebar-link @if(request()->routeIs('tentangkami.*')) active @endif">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Edit Tentang Kami</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('perizinan.index') }}" class="sidebar-link @if(request()->routeIs('perizinan.*')) active @endif">
                        <i class="bi bi-shield-check"></i>
                        <span>Edit Perizinan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('libraries.index') }}" class="sidebar-link @if(request()->routeIs('libraries.*')) active @endif">
                        <i class="bi bi-collection-fill"></i>
                        <span>Edit Library</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('regulasi-manage.index') }}" class="sidebar-link @if(request()->routeIs('regulasi-manage.*')) active @endif">
                        <i class="bi bi-file-earmark-ruled-fill"></i>
                        <span>Edit Regulasi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('sertifikasi-manage.index') }}" class="sidebar-link @if(request()->routeIs('sertifikasi-manage.*')) active @endif">
                        <i class="bi bi-patch-check-fill"></i>
                        <span>Edit Sertifikasi</span>
                    </a>
                </li>
                
                @if(Auth::user()->usertype === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.register.create') }}" class="sidebar-link @if(request()->routeIs('admin.register.create')) active @endif">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>{{ __('Tambah Pengguna') }}</span>
                    </a>
                </li>
                @endif
            </ul>

            <div class="dropdown user-profile w-100">
                <a href="#" class="user-info-toggle dropdown-toggle d-flex align-items-center p-2 border rounded" id="dropdownUserOffcanvas" data-bs-toggle="dropdown" aria-expanded="false">
                    
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=10b981&background=f0fdf4&font-size=0.4&bold=true" 
                         alt="avatar" class="rounded-circle me-3 user-avatar" style="width: 40px; height: 40px;">

                    <div class="d-flex flex-column text-start">
                        <strong class="text-truncate" style="max-width: 150px;">{{ Auth::user()->name }}</strong>
                        <small class="text-muted">{{ Auth::user()->usertype }}</small>
                    </div>
                </a>
                <ul class="dropdown-menu text-small shadow w-100" aria-labelledby="dropdownUserOffcanvas">
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-circle me-2"></i> {{ __('Profile') }}
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> {{ __('Log Out') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>