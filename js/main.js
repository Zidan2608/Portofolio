/**
 * Portfolio - Main JavaScript
 */

(function() {
    'use strict';

    // ========================================
    // CONFIGURATION
    // ========================================
    const CONFIG = {
        cursorSmoothness: 0.12,
        cursorHoverScale: 2.5,
        scrollOffset: 72,
        animationThreshold: 0.15,
        scrollToTopThreshold: 300
    };

    // ========================================
    // CUSTOM CURSOR (Desktop Only)
    // ========================================
    const cursor = document.getElementById('cursor');
    const trail = document.getElementById('cursorTrail');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    // Skip cursor on touch devices or reduced motion
    if (!document.body.classList.contains('no-cursor') && isFinePointer && !prefersReducedMotion && cursor && trail) {
        let mx = 0, my = 0, tx = 0, ty = 0;

        // Track mouse position
        document.addEventListener('mousemove', e => {
            mx = e.clientX;
            my = e.clientY;
            cursor.style.left = mx + 'px';
            cursor.style.top = my + 'px';
            cursor.classList.remove('is-hidden');
            trail.classList.remove('is-hidden');
        });

        document.addEventListener('mouseleave', () => {
            cursor.classList.add('is-hidden');
            trail.classList.add('is-hidden');
        });

        // Smooth trail animation using requestAnimationFrame
        function animTrail() {
            tx += (mx - tx) * CONFIG.cursorSmoothness;
            ty += (my - ty) * CONFIG.cursorSmoothness;
            trail.style.left = tx + 'px';
            trail.style.top = ty + 'px';
            requestAnimationFrame(animTrail);
        }
        animTrail();

        // Delegated cursor hover effects (covers dynamically added modal actions)
        const hoverSelector = 'a, button, .chip, .skill-tag-pill, input, textarea, .project-card';
        document.addEventListener('mouseover', e => {
            if (e.target.closest(hoverSelector)) {
                cursor.style.transform = `translate(-50%,-50%) scale(${CONFIG.cursorHoverScale})`;
            }
        });
        document.addEventListener('mouseout', e => {
            if (e.target.closest(hoverSelector)) {
                cursor.style.transform = 'translate(-50%,-50%) scale(1)';
            }
        });
    }

    // ========================================
    // MOBILE NAVIGATION TOGGLE
    // ========================================
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');

    function setMobileMenuOpen(open) {
        if (!navToggle || !navLinks) return;
        navToggle.classList.toggle('active', open);
        navLinks.classList.toggle('active', open);
        navToggle.setAttribute('aria-expanded', String(open));
    }

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            const isOpen = !navLinks.classList.contains('active');
            setMobileMenuOpen(isOpen);
        });

        // Close mobile menu when clicking a link
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => setMobileMenuOpen(false));
        });

        // Close mobile menu on outside click or Escape
        document.addEventListener('click', e => {
            if (!navToggle.contains(e.target) && !navLinks.contains(e.target)) {
                setMobileMenuOpen(false);
            }
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && navLinks.classList.contains('active')) {
                setMobileMenuOpen(false);
                navToggle.focus();
            }
        });
    }

    // ========================================
    // INTERSECTION OBSERVER FOR ANIMATIONS
    // ========================================
    const observerOptions = {
        threshold: CONFIG.animationThreshold
    };

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');

                // Animate skill bars when visible
                const skillBars = entry.target.querySelectorAll('.skill-bar-fill');
                skillBars.forEach(bar => {
                    bar.classList.add('animate');
                });
            }
        });
    }, observerOptions);

    // Observe all elements with fade-up class
    document.querySelectorAll('.fade-up').forEach(el => {
        observer.observe(el);
    });

    // ========================================
    // HERO IMMEDIATE REVEAL
    // ========================================
    setTimeout(() => {
        const heroElements = document.querySelectorAll('#hero .fade-up, .stats-bar .fade-up');
        heroElements.forEach(el => el.classList.add('visible'));
    }, 100);

    // ========================================
    // CONTACT FORM & COPY EMAIL HANDLING
    // ========================================
    const contactForm = document.getElementById('contactForm');
    const formStatus = document.getElementById('formStatus');
    const copyEmailBtn = document.getElementById('copyEmailBtn');
    const CONTACT_EMAIL = 'Fahruzidanalmustafa312@gmail.com';
    let formStatusTimer = null;

    if (copyEmailBtn) {
        copyEmailBtn.addEventListener('click', async () => {
            const email = copyEmailBtn.dataset.email || CONTACT_EMAIL;
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(email);
                } else {
                    const tempInput = document.createElement('input');
                    tempInput.value = email;
                    document.body.appendChild(tempInput);
                    tempInput.select();
                    document.execCommand('copy');
                    document.body.removeChild(tempInput);
                }
                copyEmailBtn.textContent = 'Tersalin ✓';
                copyEmailBtn.classList.add('copied');
                setTimeout(() => {
                    copyEmailBtn.textContent = 'Salin';
                    copyEmailBtn.classList.remove('copied');
                }, 2200);
            } catch (err) {
                showFormStatus('Gagal menyalin email. Silakan salin manual: ' + email, 'error');
            }
        });
    }

    if (contactForm) {
        contactForm.addEventListener('submit', e => {
            e.preventDefault();

            const submitBtn = contactForm.querySelector('.btn-submit');
            const formData = new FormData(contactForm);

            const name = (formData.get('name') || '').toString().trim();
            const email = (formData.get('email') || '').toString().trim();
            const message = (formData.get('message') || '').toString().trim();

            if (!name || !email || !message) {
                showFormStatus('Mohon lengkapi semua field yang diperlukan.', 'error');
                return;
            }

            if (!isValidEmail(email)) {
                showFormStatus('Format email tidak valid.', 'error');
                return;
            }

            const subject = encodeURIComponent(`[Portofolio] Pesan dari ${name}`);
            const body = encodeURIComponent(`Nama: ${name}\nEmail: ${email}\n\nPesan:\n${message}`);
            const mailtoUrl = `mailto:${CONTACT_EMAIL}?subject=${subject}&body=${body}`;

            window.location.href = mailtoUrl;

            showFormStatus(
                `Membuka aplikasi email Anda. Jika tidak terbuka otomatis, kirim ke ${CONTACT_EMAIL}.`,
                'success'
            );
            contactForm.reset();
            submitBtn.textContent = 'Email Disiapkan ✓';

            setTimeout(() => {
                submitBtn.textContent = 'Kirim Pesan →';
            }, 3000);
        });
    }

    function showFormStatus(message, type) {
        if (!formStatus) return;
        clearTimeout(formStatusTimer);
        formStatus.textContent = message;
        formStatus.className = `form-status ${type}`;

        formStatusTimer = setTimeout(() => {
            formStatus.className = 'form-status';
        }, 6000);
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // ========================================
    // PROJECT DETAIL MODAL
    // ========================================
    const modal = document.getElementById('projectModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalCategory = document.getElementById('modalCategory');
    const modalYear = document.getElementById('modalYear');
    const modalPreview = document.getElementById('modalPreview');
    const modalDesc = document.getElementById('modalDesc');
    const modalFeatures = document.getElementById('modalFeatures');
    const modalTags = document.getElementById('modalTags');
    const modalActions = document.getElementById('modalActions');

    let lastFocused = null;

    if (modal) {
        document.querySelectorAll('[data-modal-open]').forEach(trigger => {
            trigger.addEventListener('click', () => openProjectModal(trigger.closest('.project-card'), trigger));
        });

        modal.querySelectorAll('[data-modal-close]').forEach(el => {
            el.addEventListener('click', closeProjectModal);
        });

        document.addEventListener('keydown', e => {
            if (modal.hidden) return;
            if (e.key === 'Escape') {
                closeProjectModal();
                return;
            }
            if (e.key === 'Tab') {
                const focusables = modal.querySelectorAll('button, a[href], [tabindex]:not([tabindex="-1"])');
                if (!focusables.length) return;
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });
    }

    function openProjectModal(card, trigger) {
        if (!card) return;

        lastFocused = trigger;
        modalTitle.textContent = card.dataset.title || '';
        modalCategory.textContent = card.dataset.category || '';
        modalYear.textContent = card.dataset.year || '';
        modalDesc.textContent = card.dataset.desc || '';

        if (modalPreview) {
            modalPreview.innerHTML = '';
            const cardImg = card.querySelector('.project-visual img');
            if (cardImg) {
                const img = document.createElement('img');
                img.src = cardImg.getAttribute('src');
                img.alt = cardImg.getAttribute('alt') || card.dataset.title || '';
                modalPreview.appendChild(img);
            }
        }

        modalFeatures.innerHTML = '';
        (card.dataset.features || '').split('|').filter(Boolean).forEach(feature => {
            const li = document.createElement('li');
            li.textContent = feature;
            modalFeatures.appendChild(li);
        });

        modalTags.innerHTML = '';
        card.querySelectorAll('.project-tag').forEach(tag => {
            const span = document.createElement('span');
            span.className = 'project-tag';
            span.textContent = tag.textContent;
            modalTags.appendChild(span);
        });

        modalActions.innerHTML = '';
        const demoLink = card.querySelector('.project-links a[href]');
        if (demoLink) {
            const a = document.createElement('a');
            a.className = 'project-link';
            a.href = demoLink.getAttribute('href');
            a.target = '_blank';
            a.rel = 'noopener noreferrer';
            a.textContent = 'Buka Live Demo →';
            modalActions.appendChild(a);
        }
        const contactLink = document.createElement('a');
        contactLink.className = 'project-link';
        contactLink.href = '#contact';
        contactLink.textContent = 'Diskusikan Proyek Serupa';
        contactLink.addEventListener('click', e => {
            e.preventDefault();
            closeProjectModal();
            const target = document.querySelector('#contact');
            if (target) {
                setTimeout(() => {
                    window.scrollTo({
                        top: target.getBoundingClientRect().top + window.pageYOffset - CONFIG.scrollOffset,
                        behavior: 'smooth'
                    });
                }, 50);
            }
        });
        modalActions.appendChild(contactLink);

        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        modal.querySelector('.project-modal-close').focus();
    }

    function closeProjectModal() {
        if (!modal || modal.hidden) return;
        modal.hidden = true;
        document.body.style.overflow = '';
        if (lastFocused) lastFocused.focus();
    }

    // ========================================
    // SCROLL-SPY ACTIVE NAV LINK
    // ========================================
    const navAnchors = document.querySelectorAll('.nav-links a[href^="#"]');
    const trackedSections = Array.from(navAnchors)
        .map(a => document.querySelector(a.getAttribute('href')))
        .filter(Boolean);

    function updateActiveNav() {
        const scrollPos = window.scrollY + CONFIG.scrollOffset + 80;
        let currentId = '';

        trackedSections.forEach(section => {
            if (scrollPos >= section.offsetTop) {
                currentId = section.id;
            }
        });

        navAnchors.forEach(anchor => {
            const target = anchor.getAttribute('href').slice(1);
            anchor.classList.toggle('active', target === currentId);
        });
    }

    if (trackedSections.length) {
        window.addEventListener('scroll', updateActiveNav, { passive: true });
        updateActiveNav();
    }

    // ========================================
    // BACK TO TOP BUTTON
    // ========================================
    const backToTopBtn = document.getElementById('backToTop');

    if (backToTopBtn) {
        // Show/hide button based on scroll position
        window.addEventListener('scroll', () => {
            if (window.scrollY > CONFIG.scrollToTopThreshold) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        }, { passive: true });

        // Smooth scroll to top
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // ========================================
    // THEME TOGGLE
    // ========================================
    const themeToggle = document.getElementById('themeToggle');

    if (themeToggle) {
        let savedTheme = 'dark';
        try {
            savedTheme = localStorage.getItem('theme') || 'dark';
        } catch (e) {}
        document.documentElement.setAttribute('data-theme', savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            document.documentElement.setAttribute('data-theme', newTheme);
            try {
                localStorage.setItem('theme', newTheme);
            } catch (e) {}
        });
    }

    // ========================================
    // AUTO UPDATE YEAR IN FOOTER
    // ========================================
    const yearElement = document.getElementById('year');
    if (yearElement) {
        yearElement.textContent = new Date().getFullYear();
    }

    // ========================================
    // SMOOTH SCROLL FOR NAV LINKS
    // ========================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - CONFIG.scrollOffset;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

})();