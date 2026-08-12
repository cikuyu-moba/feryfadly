@extends('layouts.app')

@section('title', $profile->name . ' | Konsultan Pajak & Founder Tax Advisory Partners')
@section('meta_description', 'Website personal ' . $profile->name . '. Konsultan pajak berlisensi dengan keahlian kepatuhan, litigasi, dan perencanaan pajak.')

@section('content')
    <!-- Header -->
    <header>
        <div class="nav-container">
            <a href="#" class="logo">
                <i class="fa-solid fa-calculator text-accent"></i> {{ explode(',', $profile->name)[0] }}<span>.</span>
            </a>
            <!-- Mobile Menu Toggle -->
            <button class="mobile-nav-toggle" aria-label="Toggle Navigation" id="mobile-toggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            <ul class="nav-links" id="nav-menu">
                <li><a href="#tentang">Tentang Saya</a></li>
                <li><a href="#perusahaan">Tax Advisory Partners</a></li>
                <li><a href="#artikel">Artikel</a></li>
                <li><a href="#instagram">Instagram</a></li>
                <li><a href="#kontak" class="nav-cta">Hubungi Saya</a></li>
            </ul>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <h1>{{ $profile->name }}</h1>
                <div class="hero-subtitle">{{ $profile->title }}</div>
                <p class="hero-description">
                    {{ $profile->about_me }}
                </p>
                <div class="hero-buttons">
                    <a href="#kontak" class="btn btn-primary">Konsultasi Sekarang</a>
                    <a href="{{ $profile->company_url }}" target="_blank" class="btn btn-secondary">Kunjungi Perusahaan Jasa</a>
                </div>
            </div>
            <div class="hero-image-wrapper">
                <div class="hero-image-frame">
                    @if($profile->photo_path)
                        <img src="{{ asset($profile->photo_path) }}" alt="{{ $profile->name }}" class="hero-image">
                    @else
                        <!-- Default Avatar Placeholder using SVG/Unsplash styling -->
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=400&q=80" alt="{{ $profile->name }}" class="hero-image">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Saya / Kredensial -->
    <section class="about-section" id="tentang">
        <div class="section-container">
            <div class="section-header">
                <h2>Profil & Keahlian</h2>
            </div>
            <div class="about-grid">
                <div class="about-details">
                    <h3>Konsultan Pajak Tepercaya untuk Solusi Finansial Anda</h3>
                    <br>
                    <p>
                        Sebagai seorang konsultan pajak berlisensi resmi, saya mendedikasikan karir profesional saya untuk membimbing bisnis dan individu melewati lanskap regulasi perpajakan yang dinamis dan kompleks di Indonesia. 
                    </p>
                    <p>
                        Pendekatan saya mengutamakan integritas, kepatuhan yang ketat terhadap hukum perpajakan yang berlaku, serta strategi perpajakan yang terukur guna mencegah sanksi administratif dan mengoptimalkan beban pajak secara legal.
                    </p>
                </div>
                <div class="credentials-list">
                    <div class="credential-card">
                        <h4><i class="fa-solid fa-briefcase text-accent"></i> Kepatuhan Pajak</h4>
                        <p>Penyusunan SPT Tahunan, PPN bulanan, dan audit kepatuhan internal.</p>
                    </div>
                    <div class="credential-card">
                        <h4><i class="fa-solid fa-shield-halved text-accent"></i> Litigasi & Pemeriksaan</h4>
                        <p>Pendampingan audit, keberatan, banding, dan penyelesaian sengketa di Pengadilan Pajak.</p>
                    </div>
                    <div class="credential-card">
                        <h4><i class="fa-solid fa-chart-line text-accent"></i> Perencanaan Pajak</h4>
                        <p>Perencanaan struktur pajak badan untuk efisiensi finansial jangka panjang.</p>
                    </div>
                    <div class="credential-card">
                        <h4><i class="fa-solid fa-graduation-cap text-accent"></i> Lisensi Resmi</h4>
                        <p>Anggota asosiasi konsultan pajak terdaftar dengan izin praktek resmi dari Direktorat Jenderal Pajak.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Banner -->
    <section class="company-banner" id="perusahaan">
        <div class="section-container">
            <h3>Tax Advisory Partners</h3>
            <p>
                Kami adalah firma jasa konsultan pajak profesional yang berdedikasi menyediakan solusi perpajakan komprehensif bagi korporasi nasional, multi-nasional, serta bisnis berkembang di Indonesia. Hubungi tim ahli kami untuk layanan perpajakan skala korporat.
            </p>
            <a href="{{ $profile->company_url }}" target="_blank" class="btn btn-primary">Lihat Web Perusahaan <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        </div>
    </section>

    <!-- Feeds Section (Articles & Instagram) -->
    <section class="feeds-section" id="artikel">
        <div class="section-container">
            <!-- Article Feed -->
            <div class="feed-block-title">
                <h2><i class="fa-solid fa-newspaper text-accent"></i> Artikel & Analisis Pajak Terbaru</h2>
            </div>
            
            <div class="feed-grid">
                @forelse($articles as $article)
                    <div class="card">
                        <div class="card-img-wrapper">
                            <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="card-img" onerror="this.src='https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=600&q=80'">
                        </div>
                        <div class="card-content">
                            <span class="card-date">{{ $article['date'] }}</span>
                            <h3 class="card-title">{{ $article['title'] }}</h3>
                            <p class="card-desc">{{ $article['description'] }}</p>
                            <a href="{{ $article['link'] }}" target="_blank" class="card-link">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                @empty
                    <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">Tidak ada artikel perpajakan yang ditemukan saat ini.</p>
                @endforelse
            </div>

            <!-- Instagram Feed -->
            <div class="feed-block-title" id="instagram">
                <h2><i class="fa-brands fa-instagram text-accent"></i> Galeri & Catatan Instagram</h2>
            </div>

            <div class="feed-grid">
                @forelse($instagramPosts as $post)
                    <div class="card">
                        <div class="card-img-wrapper">
                            <span class="instagram-tag"><i class="fa-brands fa-instagram"></i> Instagram</span>
                            @if($post->image_path)
                                @if(str_starts_with($post->image_path, 'http'))
                                    <img src="{{ $post->image_path }}" alt="Instagram Post" class="card-img">
                                @else
                                    <img src="{{ asset($post->image_path) }}" alt="Instagram Post" class="card-img">
                                @endif
                            @else
                                <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=600&q=80" alt="Instagram Post" class="card-img">
                            @endif
                        </div>
                        <div class="card-content">
                            <span class="card-date">{{ $post->updated_at->format('d M Y') }}</span>
                            <p class="card-desc" style="margin-bottom: 1.5rem;">
                                {{ $post->caption }}
                            </p>
                            <a href="{{ $post->post_url }}" target="_blank" class="card-link">Lihat Postingan <i class="fa-solid fa-up-right-from-square"></i></a>
                        </div>
                    </div>
                @empty
                    <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">Belum ada postingan Instagram yang ditambahkan.</p>
                @endforelse
            </div>
            
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ $profile->instagram_url }}" target="_blank" class="btn btn-secondary"><i class="fa-brands fa-instagram"></i> Kunjungi Instagram Saya</a>
            </div>
        </div>
    </section>

    <!-- Hubungi Saya -->
    <section class="contact-section" id="kontak">
        <div class="section-container">
            <div class="section-header">
                <h2>Hubungi Saya</h2>
            </div>
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Hubungi Langsung untuk Konsultasi Perpajakan</h3>
                    <p style="color: var(--text-muted); margin-bottom: 2rem;">
                        Silakan kirimkan pesan Anda melalui formulir di samping, atau hubungi saya melalui jalur kontak resmi di bawah ini.
                    </p>
                    <div class="contact-info-list">
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                            <div class="contact-text">
                                <h5>Kantor Jasa</h5>
                                <p>{!! nl2br(e($profile->office_address)) !!}</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
                            <div class="contact-text">
                                <h5>Email Resmi</h5>
                                <p>{{ $profile->email }}</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
                            <div class="contact-text">
                                <h5>Telepon / WhatsApp</h5>
                                <p>
                                    @php
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $profile->phone);
                                        if (str_starts_with($cleanPhone, '0')) {
                                            $cleanPhone = '62' . substr($cleanPhone, 1);
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" style="color: var(--primary-color); font-weight: 600; text-decoration: underline;">
                                        <i class="fa-brands fa-whatsapp text-success"></i> {{ $profile->phone }}
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form action="#" method="POST" onsubmit="sendConsultationEmail(event)">
                        <div class="form-group">
                            <label for="contact-name">Nama Lengkap</label>
                            <input type="text" id="contact-name" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Alamat Email</label>
                            <input type="email" id="contact-email" class="form-control" placeholder="nama@email.com" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-subject">Subjek / Masalah Perpajakan</label>
                            <input type="text" id="contact-subject" class="form-control" placeholder="Contoh: Audit Pajak Badan, SPT Tahunan" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-message">Pesan / Penjelasan Detail</label>
                            <textarea id="contact-message" rows="5" class="form-control" placeholder="Tuliskan pertanyaan atau deskripsi kebutuhan perpajakan Anda..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Kirim Pesan Konsultasi</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-about">
                <h4>{{ $profile->name }}</h4>
                <p>Konsultan Pajak Terdaftar yang fokus pada solusi legal, berintegritas, dan efisien untuk kepatuhan finansial Anda.</p>
                <div class="footer-socials">
                    <a href="{{ $profile->instagram_url }}" target="_blank" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                    <a href="{{ $profile->company_url }}" target="_blank" class="social-icon"><i class="fa-solid fa-globe"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Navigasi</h4>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem;">
                    <li><a href="#tentang">Tentang Saya</a></li>
                    <li><a href="#perusahaan">Tax Advisory Partners</a></li>
                    <li><a href="#artikel">Artikel</a></li>
                    <li><a href="#instagram">Instagram</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ $profile->name }}. All Rights Reserved. Powered by arhana.my.id.</p>
        </div>
    </footer>
@endsection

@section('scripts')
<script>
    function sendConsultationEmail(event) {
        event.preventDefault();
        const name = document.getElementById('contact-name').value;
        const email = document.getElementById('contact-email').value;
        const subject = document.getElementById('contact-subject').value;
        const message = document.getElementById('contact-message').value;
        
        const toEmail = "{{ $profile->email }}";
        const emailBody = `Halo,\n\nSaya ${name} (${email}) ingin berkonsultasi mengenai perpajakan.\n\nDetail Kebutuhan/Masalah:\n${message}\n\nTerima kasih.`;
        
        // Construct Gmail compose URL & fallback to standard mailto
        const gmailUrl = `https://mail.google.com/mail/?view=cm&fs=1&to=${toEmail}&su=${encodeURIComponent(subject)}&body=${encodeURIComponent(emailBody)}`;
        const mailtoUrl = `mailto:${toEmail}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(emailBody)}`;
        
        // Check if on a mobile device or not, open Gmail or mailto
        if (/Android|iPhone|iPad|iPod/i.test(navigator.userAgent)) {
            window.location.href = mailtoUrl;
        } else {
            // Desktop opens direct web Gmail compose in new tab, and triggers mailto fallback after if closed
            const newWindow = window.open(gmailUrl, '_blank');
            if(!newWindow || newWindow.closed || typeof newWindow.closed=='undefined') {
                window.location.href = mailtoUrl;
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('mobile-toggle');
        const navMenu = document.getElementById('nav-menu');
        
        toggleBtn.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            
            // Toggle icon
            const icon = toggleBtn.querySelector('i');
            if (navMenu.classList.contains('active')) {
                icon.className = 'fa-solid fa-xmark';
            } else {
                icon.className = 'fa-solid fa-bars';
            }
        });
        
        // Close menu when clicking nav link
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                toggleBtn.querySelector('i').className = 'fa-solid fa-bars';
            });
        });

        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px"
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal-active');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        const revealElements = document.querySelectorAll('.about-section, .feeds-section, .contact-section, .company-banner');
        revealElements.forEach(el => {
            el.classList.add('reveal-item');
            observer.observe(el);
        });

        // Re-trigger staggered animation when Tentang Saya link is clicked
        const tentangLink = document.querySelector('a[href="#tentang"]');
        const tentangSection = document.getElementById('tentang');
        if (tentangLink && tentangSection) {
            tentangLink.addEventListener('click', function() {
                tentangSection.classList.remove('reveal-active');
                void tentangSection.offsetWidth; // Force browser layout recalculation
                setTimeout(() => {
                    tentangSection.classList.add('reveal-active');
                }, 100);
            });
        }
    });
</script>
@endsection
