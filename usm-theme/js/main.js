/**
 * Moldova Pitorească — main.js
 * Animații, header interactiv, bară de progres lectură
 */
(function () {
    'use strict';

    // ────────────────────────────────────────────────────────
    // 1. HEADER — transparent → scrolled
    // ────────────────────────────────────────────────────────
    const header = document.getElementById('site-header');

    function updateHeader() {
        if (!header) return;
        if (window.scrollY > 60) {
            header.classList.add('scrolled');
            header.classList.remove('transparent');
        } else if (header.classList.contains('transparent') || document.body.classList.contains('is-front-page')) {
            header.classList.remove('scrolled');
            header.classList.add('transparent');
        }
    }

    if (header && (header.classList.contains('transparent') || document.body.classList.contains('is-front-page'))) {
        window.addEventListener('scroll', updateHeader, { passive: true });
        updateHeader();
    }


    // ────────────────────────────────────────────────────────
    // 2. BARĂ DE PROGRES LECTURĂ
    // ────────────────────────────────────────────────────────
    const progressBar = document.getElementById('readingProgress');
    if (progressBar) {
        window.addEventListener('scroll', function () {
            const docH   = document.documentElement.scrollHeight - window.innerHeight;
            const scrolled = docH > 0 ? (window.scrollY / docH) * 100 : 0;
            progressBar.style.width = scrolled + '%';
        }, { passive: true });
    }


    // ────────────────────────────────────────────────────────
    // 3. REVEAL LA SCROLL
    // ────────────────────────────────────────────────────────
    const revealEls = document.querySelectorAll('.reveal');

    if (revealEls.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealEls.forEach(function (el) { observer.observe(el); });
    } else {
        // Fallback: afișează imediat
        revealEls.forEach(function (el) { el.classList.add('visible'); });
    }


    // ────────────────────────────────────────────────────────
    // 4. MENIU MOBIL TOGGLE
    // ────────────────────────────────────────────────────────
    const toggleBtn = document.querySelector('.menu-toggle');
    const navMenu   = document.getElementById('site-navigation');

    if (toggleBtn && navMenu) {
        toggleBtn.addEventListener('click', function () {
            const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
            toggleBtn.setAttribute('aria-expanded', !isOpen);
            navMenu.classList.toggle('open', !isOpen);
        });

        // Închide la click pe link
        navMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navMenu.classList.remove('open');
                toggleBtn.setAttribute('aria-expanded', 'false');
            });
        });

        // Ascunde meniu la resize
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                navMenu.classList.remove('open');
                toggleBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }


    // ────────────────────────────────────────────────────────
    // 5. SMOOTH SCROLL PENTRU LINK-URI ANCORĂ
    // ────────────────────────────────────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                const offset = (header ? header.offsetHeight : 0) + 20;
                window.scrollTo({
                    top: target.getBoundingClientRect().top + window.scrollY - offset,
                    behavior: 'smooth'
                });
            }
        });
    });


    // ────────────────────────────────────────────────────────
    // 6. ANIMAȚIE COUNTER STATS
    // ────────────────────────────────────────────────────────
    const statNumbers = document.querySelectorAll('.stat-number');

    if (statNumbers.length && 'IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                const el  = entry.target;
                const raw = el.textContent.replace(/[^0-9]/g, '');
                const end = parseInt(raw, 10);
                if (!end) return;

                const suffix = el.textContent.replace(/[0-9]/g, '');
                let current  = 0;
                const duration = 1400;
                const step   = Math.ceil(end / (duration / 16));
                const timer  = setInterval(function () {
                    current = Math.min(current + step, end);
                    el.textContent = current + suffix;
                    if (current >= end) clearInterval(timer);
                }, 16);

                counterObserver.unobserve(el);
            });
        }, { threshold: 0.5 });

        statNumbers.forEach(function (el) { counterObserver.observe(el); });
    }


    // ────────────────────────────────────────────────────────
    // 7. HOVER EFECT PE CARDURI — tilt subtil
    // ────────────────────────────────────────────────────────
    document.querySelectorAll('.post-card').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top)  / rect.height - 0.5;
            card.style.transform = 'translateY(-6px) perspective(600px) rotateX(' + (-y * 3) + 'deg) rotateY(' + (x * 3) + 'deg)';
        });
        card.addEventListener('mouseleave', function () {
            card.style.transform = '';
        });
    });


    // ────────────────────────────────────────────────────────
    // 8. LAZY LOADING IMAGINI — fade in
    // ────────────────────────────────────────────────────────
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    lazyImages.forEach(function (img) {
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.6s ease';
        img.addEventListener('load', function () {
            img.style.opacity = '1';
        });
        if (img.complete) img.style.opacity = '1';
    });

})();
