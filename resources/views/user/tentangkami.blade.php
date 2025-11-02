<x-layouts.nav>
    <link rel="stylesheet" href="{{ asset('css/tentangkami.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <x-slot name="title">Tentang Kami | PT. Samudera Rejeki Perkasa</x-slot>
    
    <div class="p-5 rounded-3 text-white hero-section d-flex flex-column align-items-center justify-content-center text-center"
         style="background-image: linear-gradient(rgba(25, 135, 84, 0.65), rgba(0, 0, 0, 0.65)), url('{{ asset('image/foto-1.png') }}'); background-size: cover; background-position: center;">
        <h1 class="fw-bold pt-5">Tentang Kami</h1>
    </div>
    
    <section id="sejarah" class="py-5 bg-light-creamy">
        <div class="container py-lg-5">
            <div class="sejarah-perusahaan-card p-0"> 
                <div class="row g-0"> 
                    <div class="col-lg-6 d-flex align-items-center"> 
                        <div>
                            <h2 class="text-start fw-bold mb-4">Sejarah Perusahaan Kami</h2> 
                            <p>
                                "Berdiri di Jakarta Pusat pada tahun 2006 sebagai perusahaan Penanaman Modal Dalam Negeri (PMDN), PT. Samudera Rejeki Perkasa segera memfokuskan operasinya pada sektor kehutanan lestari, khususnya Pengelolaan Hutan Alam di Kabupaten Murung Raya, Kalimantan Tengah, dan memulai operasi resmi pada tahun 2012 dengan izin IUPHHK-HA; komitmen pengelolaan yang bertanggung jawab ini terus diperkuat hingga tahun 2023, di mana areal kerjanya ditetapkan seluas 87.543,48 hektar, sebuah pencapaian yang didampingi oleh keberhasilan meraih Sertifikat Legalitas Kayu (S-LK) pada tahun 2016 dan mempertahankan Sertifikat Pengelolaan Hutan Produksi Lestari (S-PHPL) dengan predikat 'Sedang' sejak tahun 2018."
                            </p>
                            <blockquote class="blockquote fst-italic text-secondary mt-4 border-start border-3 ps-3">
                                "Dedikasi kami untuk hutan lestari adalah warisan yang kami bangun untuk generasi mendatang."
                            </blockquote>
                        </div>
                    </div>
                    <div class="col-lg-6"> 
                        <div class="sejarah-perusahaan-image-wrapper">
                            <img src="{{ asset('image/foto-1.png') }}"
                                alt="Tim PT. Samudera Rejeki Perkasa"
                                class="sejarah-perusahaan-image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="visi-misi-tujuan" class="vision-mission-goal-section">
        <div class="container py-lg-5">
            <h2 class="text-center mb-5 section-title">
                Pilar PBPH Kami
            </h2>
            
            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="vm-card">
                        <i class="bi bi-eye-fill icon-xl mb-3 text-theme"></i> <h4>Visi Kami</h4>
                        <p class="fst-italic">
                            “Mewujudkan PBPH PT. SAMUDERA REJEKI PERKASA menjadi Unit Manajemen Pengusahaan Hutan
                            yang mengelola hutan dengan penuh tanggung jawab, memberikan manfaat yang lestari
                            bagi stakeholders secara optimal dan berkesinambungan dalam fungsi
                            <span class="fw-bold text-theme">Ekologis</span>, <span class="fw-bold text-theme">Produksi</span>, dan
                            <span class="fw-bold text-theme">Sosial</span>.”
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="vm-card">
                        <i class="bi bi-tools icon-xl mb-3 text-theme"></i> <h4>Misi Strategis</h4>
                        <ul class="list-unstyled">
                            <li>Mengelola hutan sesuai dengan prinsip Pengelolaan Hutan Lestari (PHL) dengan mengakomodasi kebutuhan stakeholders untuk menigkatkan produktivitas, kualitas, dan nilai sumber daya hutan. </li>
                            <li>Mengoptimalkan manfaat hasil hutan kayu, non kayu dan jasa lingkungan serta potensi lainnya, dalam rangka meningkatkan pendapatan dan keuntungan perusahaan serta kesejahteraan masyarakat (sekitar hutan).</li>
                            <li>Membangun sumberdaya manusia yang jujur dan bertanggung jawab, berwibawa serta profesional.</li>
                            <li>Melaksanakan peraturan Tebang Pilih Tanam Indoneia (TPTI) dan Reduce Impact Logging (RIL) secara benar dan lengkap dengan tetap mengakomodasikan segala perkembangan sistem silvikultur yang ada.</li>
                            <li>Melaksanakan pengelolaan keuangan Perusahaan mengacu pada Standard Keuangan Akuntansi Pengusahaan Hutan.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="vm-card">
                        <i class="bi bi-bullseye icon-xl mb-3 text-theme"></i> <h4>Tujuan PBPH</h4>
                        <ul class="list-unstyled">
                            <li>Memperoleh keuntungan finansial ekonomi dari kegiatan pengelolaan hutan dalam kerangka Pengelolaan Hutan Lestari (PHL).</li>
                            <li>Menjamin terwujudnya kelestarian fungsi produksi, kelestarian fungsi lingkungan, dan kelestarian fungsi sosial kawasan hutan.</li>
                            <li>Meningkatkan peranan perusahaan dalam pendapatan nasional dan daerah, serta memperkuat sektor kehutanan di Kabupaten Murung Raya dan Provinsi Kalimantan Tengah sebagai penghasil bahan baku bagi industri pengelolaan kayu primer.</li>
                            <li>Meningkatkan dan mempertahankan fungsi hutan sebagai sistem ekologi penyangga kehidupan.</li>
                            <li>Meningkatkan peranan perusahaan dalam menyediakan lapangan kerja dan kesempatan kerja daerah/lokal.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="struktur-organisasi" class="py-5 bg-white">
        <div class="container py-lg-5">
            <h2 class="text-center mb-5 section-title">
                Struktur Organisasi Perusahaan
            </h2>
            <div class="organizational-chart-container card border-0 p-4 p-lg-5 bg-light-gray-warm">
                <img src="{{ asset('storage/' . $visiMisi->url_gambar_struktur_organisasi) }}"
                    class="organizational-chart img-fluid"
                    alt="Diagram Struktur Organisasi PT. Samudera Rejeki Perkasa"
                    onerror="this.style.display='none'">
                <div class="text-center mt-4 text-muted fst-italic">
                    <p class="mb-0">
                        <i class="bi bi-info-circle me-1"></i> Diagram ini mencerminkan hierarki dan tanggung jawab manajemen kami.
                    </p>
                </div>
            </div>
        </div>
    </section>

</x-layouts.nav>