@extends('layouts.app')
@section('title', 'Kontak')
@section('content')
<style>
    .contact-stage {
        position: relative;
        min-height: 640px;
        display: grid;
        place-items: center;
        perspective: 1200px;
        overflow: hidden;
    }
    .contact-stage::before,
    .contact-stage::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        filter: blur(2px);
        pointer-events: none;
    }
    .contact-stage::before {
        width: 520px;
        height: 520px;
        left: -180px;
        bottom: -260px;
        background: radial-gradient(circle, rgba(37,99,235,.28), rgba(37,99,235,0) 68%);
    }
    .contact-stage::after {
        width: 420px;
        height: 420px;
        right: -150px;
        top: -220px;
        background: radial-gradient(circle, rgba(14,165,233,.25), rgba(14,165,233,0) 68%);
    }
    .contact-3d-card {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 760px;
        border: 1px solid rgba(255,255,255,.75);
        border-radius: 28px;
        background: linear-gradient(145deg, rgba(255,255,255,.96), rgba(241,245,249,.92));
        box-shadow:
            0 30px 70px rgba(30,64,175,.18),
            18px 18px 40px rgba(15,23,42,.08),
            -12px -12px 30px rgba(255,255,255,.9);
        transform-style: preserve-3d;
        transition: transform .16s ease-out;
    }
    .contact-3d-card::after {
        content: "";
        position: absolute;
        inset: 14px;
        border: 1px solid rgba(148,163,184,.18);
        border-radius: 20px;
        pointer-events: none;
    }
    .contact-profile {
        position: relative;
        transform: translateZ(55px);
    }
    .contact-profile-ring {
        display: inline-flex;
        padding: 7px;
        border-radius: 50%;
        background: linear-gradient(145deg,#2563eb,#38bdf8,#2563eb);
        box-shadow: 0 18px 36px rgba(37,99,235,.28);
    }
    .contact-profile img {
        display: block;
        width: 180px;
        height: 180px;
        border: 6px solid #fff;
        border-radius: 50%;
        object-fit: cover;
    }
    .contact-info-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 12px;
        transform: translateZ(32px);
    }
    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-height: 92px;
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: rgba(255,255,255,.78);
        box-shadow: 0 10px 24px rgba(15,23,42,.055);
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .contact-info-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 30px rgba(37,99,235,.12);
    }
    .contact-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #fff;
        background: linear-gradient(145deg,#2563eb,#0ea5e9);
        box-shadow: 0 8px 18px rgba(37,99,235,.22);
    }
    .contact-info-item.address-item {
        grid-column: 1 / -1;
    }
    .contact-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        transform: translateZ(42px);
    }
    .contact-actions .btn {
        min-width: 150px;
    }
    @media (max-width: 767.98px) {
        .contact-stage { min-height: auto; padding: 10px 0 20px; }
        .contact-3d-card { border-radius: 22px; }
        .contact-profile img { width: 145px; height: 145px; }
        .contact-info-grid { grid-template-columns: 1fr; }
        .contact-info-item.address-item { grid-column: auto; }
        .contact-actions .btn { width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) {
        .contact-3d-card { transition: none; }
    }
</style>
<section class="hero contact-stage py-5">
    <div class="container py-lg-4">
        <div class="d-flex justify-content-center">
            <article class="contact-3d-card p-4 p-md-5" id="contactCard">
                <div class="contact-profile text-center mb-4">
                    <div class="contact-profile-ring mb-3">
                        <img src="{{ asset('images/foto-profil.jpg') }}" alt="Foto profil Decky Pramudia">
                    </div>
                    <span class="d-block text-primary fw-semibold">Pengelola Sarana Prasarana</span>
                    <h1 class="h2 fw-bold mt-1 mb-0">Decky Pramudia</h1>
                </div>

                <div class="contact-info-grid mb-4">
                    <div class="contact-info-item">
                        <span class="contact-icon"><i class="bi bi-envelope"></i></span>
                        <div><strong>Email</strong><br><a class="text-secondary text-decoration-none" href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=deckypramudia18@gmail.com" target="_blank" rel="noopener">deckypramudia18@gmail.com</a></div>
                    </div>
                    <div class="contact-info-item">
                        <span class="contact-icon"><i class="bi bi-whatsapp"></i></span>
                        <div><strong>WhatsApp / Telepon</strong><br><a class="text-secondary text-decoration-none" href="https://wa.me/6285693607109" target="_blank" rel="noopener">085693607109</a></div>
                    </div>
                    <div class="contact-info-item address-item">
                        <span class="contact-icon"><i class="bi bi-geo-alt"></i></span>
                        <div><strong>Alamat</strong><br><a class="text-secondary text-decoration-none" href="https://www.google.com/maps/search/?api=1&amp;query=Kp.%20Parahu%2C%20Ds.%20Parahu%2C%20RT%2FRW%20003%2F001%2C%20Kec.%20Sukamulya%2C%20Kab.%20Tangerang%2C%20Provinsi%20Banten" target="_blank" rel="noopener">Kp. Parahu, Ds. Parahu, RT/RW 003/001, Kec. Sukamulya, Kab. Tangerang, Provinsi Banten</a></div>
                    </div>
                    <div class="contact-info-item address-item">
                        <span class="contact-icon"><i class="bi bi-clock"></i></span>
                        <div><strong>Jam Layanan</strong><br><span class="text-secondary">Senin–Jumat, 08.00–16.00 WIB</span></div>
                    </div>
                </div>

                <div class="contact-actions">
                    <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=deckypramudia18@gmail.com" target="_blank" rel="noopener" class="btn btn-primary"><i class="bi bi-envelope me-2"></i>Kirim Email</a>
                    <a href="https://wa.me/6285693607109" target="_blank" rel="noopener" class="btn btn-success"><i class="bi bi-whatsapp me-2"></i>Chat WhatsApp</a>
                </div>
            </article>
        </div>
    </div>
</section>
<script>
const contactCard = document.getElementById('contactCard');

if (contactCard && window.matchMedia('(pointer:fine)').matches) {
    contactCard.addEventListener('mousemove', function (event) {
        const rect = contactCard.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width - 0.5;
        const y = (event.clientY - rect.top) / rect.height - 0.5;
        contactCard.style.transform = `rotateY(${x * 8}deg) rotateX(${y * -8}deg) translateY(-4px)`;
    });

    contactCard.addEventListener('mouseleave', function () {
        contactCard.style.transform = 'rotateY(0deg) rotateX(0deg) translateY(0)';
    });
}
</script>
@endsection
