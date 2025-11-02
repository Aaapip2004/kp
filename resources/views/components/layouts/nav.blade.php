<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PT. Samudera Rejeki Perkasa</title>
    <link 
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
      rel="stylesheet" 
    >
    <link 
      rel="stylesheet" 
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >
    <link 
      rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
      referrerpolicy="no-referrer" 
    />
    


    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dokumen_lingkungan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sertifikasi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/regulasi.css') }}"> 
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-lg fixed-top py-3" id="mainNav">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center fw-bolder fs-5" href="{{ route('home') }}">
            <img src="{{ asset('image/foto-2.png') }}" alt="Logo PT. Samudera Rejeki Perkasa" style="height: 40px; width: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #ffffff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease-in-out;">
            <span class="ms-2 text-uppercase">PT. Samudera Rejeki Perkasa</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tentangkami') ? 'active' : '' }}" aria-current="page" href="{{ route('tentangkami') }}">Tentang Kami</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle @if(Route::currentRouteNamed('skpbph') || Route::currentRouteNamed('dokumenlingkungan')) active @endif" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Perizinan
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item" href="{{ route('public.sk_pbph') }}">SK PBPH</a></li>
                        <li><a class="dropdown-item" href="{{ route('public.dokumen_lingkungan') }}">Dokumen Lingkungan</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('library') ? 'active' : '' }}" href="{{ route('library') }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('regulasi.public') ? 'active' : '' }}" href="{{ route('regulasi.public') }}">Regulasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sertifikasi') ? 'active' : '' }}" href="{{ route('sertifikasi') }}">Sertifikasi</a>
                </li>
            </ul>

<ul class="navbar-nav ms-auto">
    <li class="nav-item">

    </li>
</ul>
        </div>
    </div>
</nav>
    <main>
        {{ $slot }}
    </main>
<footer class="footer-enhanced text-white py-5" style="background: linear-gradient(135deg, #232526, #3a3d3f);">
        <div class="container">
            <div class="row gy-5 align-items-start">
                <div class="col-lg-5 col-md-12">
                    <div class="footer-brand mb-4 d-flex align-items-center gap-3">
                        <span class="footer-brand-icon" style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background-color: rgba(255, 255, 255, 0.05); border-radius: 50%;"><i class="fa-solid fa-anchor"></i></span>
                        <h5 class="mb-0 text-white">PT. Samudera Rejeki Perkasa</h5>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-3 map-buttons">
                        <button class="btn btn-sm btn-outline-light active" onclick="changeMap(this)" data-location="pusat">Kantor Pusat</button>
                        <button class="btn btn-sm btn-outline-light" onclick="changeMap(this)" data-location="cabang">Kantor Cabang</button>
                        <button class="btn btn-sm btn-outline-light" onclick="changeMap(this)" data-location="camp">Camp</button>
                    </div>
                    <div class="map-container" style="border-radius: 14px; overflow: hidden; height: 250px;">
                        <iframe id="locationMap" src="" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="col-lg-7 col-md-12">
                    <div class="row">
                        <div class="col-md-5 col-lg-6">
                            <h5 class="mb-3 text-white">Navigasi</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="#" class="footer-nav-link text-decoration-none" style="color: #adb5bd;"><i class="fa-regular fa-circle"></i> Tentang Kami</a></li>
                                <li class="mb-2"><a href="#" class="footer-nav-link text-decoration-none" style="color: #adb5bd;"><i class="fa-regular fa-circle"></i> Perizinan</a></li>
                                <li class="mb-2"><a href="#" class="footer-nav-link text-decoration-none" style="color: #adb5bd;"><i class="fa-regular fa-circle"></i> Regulasi</a></li>
                                <li><a href="#" class="footer-nav-link text-decoration-none" style="color: #adb5bd;"><i class="fa-regular fa-circle"></i> Sertifikasi</a></li>
                            </ul>
                        </div>
                        <div class="col-md-7 col-lg-6">
                            <h5 class="mb-3 text-white">Hubungi Kami</h5>
                            <ul class="list-unstyled small footer-contact-list">
                                <li class="mb-3 d-flex align-items-start"><i class="fa-solid fa-fw fa-map-marker-alt me-3 pt-1"></i><span>Jl. Jenderal Sudirman Kav. 52-53, Jakarta Selatan</span></li>
                                <li class="mb-3 d-flex align-items-start"><i class="fa-solid fa-fw fa-phone me-3 pt-1"></i><span>(021) 1234 5678</span></li>
                                <li class="d-flex align-items-start"><i class="fa-solid fa-fw fa-envelope me-3 pt-1"></i><span>info@samudera-rp.com</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start">
                <div class="small footer-bottom mb-3 mb-md-0">
                    © 2025 PT. Samudera Rejeki Perkasa — Semua Hak Cipta Dilindungi
                </div>
                <div class="social-icons">
                    <a href="#" style="color: #adb5bd;"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" style="color: #adb5bd;"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" style="color: #adb5bd;"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script 
      src="https://code.jquery.com/jquery-3.7.1.js">
    </script>
    
    <script 
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

    <script>
        const mapLocations = {
          pusat: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.476686196237!2d106.82198031533203!3d-6.200302995510697!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3f2d6b9d6c3%3A0x277ac7a9e1e0a87a!2sSudirman%20Central%20Business%20District%20(SCBD)!5e0!3m2!1sen!2sid!4v1678888888888!5m2!1sen!2sid",
          cabang: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.017757975871!2d106.7996163153323!3d-6.261492495467016!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1e82828b6a9%3A0x6c6e1a4d1f1110e0!2sCilandak%20Town%20Square!5e0!3m2!1sen!2sid!4v1678888999999!5m2!1sen!2sid",
          camp: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.111879717757!2d110.40866031534426!3d-7.777977994392471!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a59e1b73b2d7f%3A0x6e6e2b3b3b3b3b3b!2sUniversitas%20Gadjah%20Mada!5e0!3m2!1sen!2sid!4v1678889000000!5m2!1sen!2sid"
        };
        function changeMap(btn) {
          const iframe = document.getElementById('locationMap');
          if (iframe) {
            const newSrc = mapLocations[btn.dataset.location];
            iframe.src = newSrc;
          }
          document.querySelectorAll('.map-buttons .btn').forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
        }
        document.addEventListener("DOMContentLoaded", () => {
          const initial = document.querySelector('.map-buttons .btn.active');
          if (initial) {
            changeMap(initial);
          }
        });
    </script>
</body>
</html>