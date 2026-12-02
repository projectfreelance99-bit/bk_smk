<footer class="footer-sibk">
    <div class="footer-inner">

        <div class="footer-brand">
            <div class="footer-logo">
                <img src="{{ asset('logosmk.png') }}" alt="Logo SMK Nurul Qarnain">
            </div>
            <div class="footer-brand-text">
                <div class="footer-brand-title">SMK NURUL QARNAIN</div>
                <div class="footer-brand-subtitle">Sistem Informasi Bimbingan Konseling</div>
            </div>
        </div>

        <nav class="footer-links">
            <a href="#" class="footer-link">Bantuan</a>
            <a href="#" class="footer-link">Kebijakan Privasi</a>
            <a href="#" class="footer-link">Syarat & Ketentuan</a>
        </nav>

        <div class="footer-copy">
            © {{ date('Y') }} <strong>SMK Nurul Qarnain</strong>. Dibuat dengan
            <i class="fas fa-heart footer-heart"></i>
            untuk pendidikan Indonesia.
        </div>

    </div>
</footer>

<style>
.footer-sibk {
    background: #ffffff;
    border-top: 1px solid rgba(13, 92, 99, 0.08);
    padding: 20px 24px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    margin-top: 40px;
}

.footer-inner {
    max-width: 1280px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
}

.footer-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.footer-logo {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: linear-gradient(135deg, #0d5c63, #14a0ab);
    display: grid;
    place-items: center;
    padding: 5px;
    box-shadow: 0 4px 12px rgba(20, 160, 171, 0.25);
    flex-shrink: 0;
}

.footer-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.footer-brand-text {
    line-height: 1.2;
}

.footer-brand-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 0.82rem;
    font-weight: 800;
    color: #1a2a3a;
    letter-spacing: 0.3px;
    white-space: nowrap;
}

.footer-brand-subtitle {
    font-size: 0.7rem;
    color: #7a8399;
    font-weight: 500;
    margin-top: 2px;
}

.footer-links {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.footer-link {
    color: #6b7f95;
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 8px;
    transition: all 0.3s;
}

.footer-link:hover {
    color: #0d5c63;
    background: rgba(20, 160, 171, 0.08);
}

.footer-copy {
    color: #7a8399;
    font-size: 0.8rem;
    font-weight: 500;
    text-align: right;
    line-height: 1.5;
}

.footer-copy strong {
    color: #1a2a3a;
    font-weight: 700;
}

.footer-heart {
    color: #ff006e;
    font-size: 0.75rem;
    margin: 0 2px;
}

@media (max-width: 768px) {
    .footer-sibk {
        padding: 18px 16px;
    }

    .footer-inner {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }

    .footer-links {
        order: 3;
    }

    .footer-copy {
        text-align: left;
        order: 2;
        width: 100%;
    }
}

@media (max-width: 480px) {
    .footer-brand-title {
        font-size: 0.78rem;
    }

    .footer-brand-subtitle {
        font-size: 0.65rem;
    }

    .footer-link {
        font-size: 0.78rem;
        padding: 5px 10px;
    }

    .footer-copy {
        font-size: 0.75rem;
    }
}
</style>
