/**
 * World-Class Animation System for SafeSportsHub
 * Fixes: Navbar motion, Scroll Spy, Magical Hero Depth
 */

document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelectorAll('.nav-link');
    const indicator = document.querySelector('.nav-indicator');
    const sections = document.querySelectorAll('section');

    // --- Navbar indicator logic ---
    function moveIndicator(element) {
        if (!element || !indicator) return;
        
        const rect = element.getBoundingClientRect();
        const parentRect = element.closest('.navbar-nav').getBoundingClientRect();
        
        indicator.style.width = `${rect.width}px`;
        indicator.style.left = `${rect.left - parentRect.left}px`;
        indicator.style.top = `${rect.top - parentRect.top + (rect.height / 2) - 17.5}px`;
        indicator.style.opacity = '1';
    }

    navLinks.forEach(link => {
        link.addEventListener('mouseenter', (e) => moveIndicator(e.target));
    });

    navbar.querySelector('.navbar-nav').addEventListener('mouseleave', () => {
        const activeLink = document.querySelector('.nav-link.active');
        if (activeLink) {
            moveIndicator(activeLink);
        } else {
            indicator.style.opacity = '0';
        }
    });

    // --- Navbar Pill Scroll Effect ---
    window.addEventListener('scroll', () => {
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // --- Scroll Spy Logic ---
    const scrollSpy = () => {
        let current = "";
        sections.forEach((section) => {
            const sectionTop = section.offsetTop;
            if (pageYOffset >= sectionTop - 150) {
                current = section.getAttribute("id");
            }
        });

        navLinks.forEach((link) => {
            link.classList.remove("active");
            if (link.getAttribute("href") === `#${current}`) {
                link.classList.add("active");
                if (indicator) moveIndicator(link);
            }
        });
    };

    window.addEventListener("scroll", scrollSpy);
    // Initial call to position indicator on load
    setTimeout(scrollSpy, 500);

    // --- Magnetic Buttons Logic ---
    const magneticBtns = document.querySelectorAll('.magnetic, .btn-premium');
    
    magneticBtns.forEach(btn => {
        btn.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            
            this.style.transform = `translate(${x * 0.2}px, ${y * 0.3}px)`;
            this.style.transition = 'transform 0.1s ease-out';
        });
        
        btn.addEventListener('mouseleave', function(e) {
            this.style.transform = `translate(0px, 0px)`;
            this.style.transition = 'transform 0.5s cubic-bezier(0.23, 1, 0.32, 1)';
        });
    });

    // --- Intersection Observer for Premium Reveal ---
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                entry.target.style.opacity = '1';
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -5% 0px' });

    document.querySelectorAll('section, .service-card, .product-card, .glass').forEach(el => {
        if (!el.classList.contains('hero-section')) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(40px)';
            el.style.transition = 'all 1s cubic-bezier(0.23, 1, 0.32, 1)';
        }
        revealObserver.observe(el);
    });

    // --- Smooth Parallax ---
    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        
        // Background Parallax
        const hero = document.querySelector('.hero-section');
        if (hero) {
            hero.style.backgroundPositionY = `${scrolled * 0.4}px`;
        }

        // Parallax data-speed items
        const parallaxItems = document.querySelectorAll('[data-speed]');
        parallaxItems.forEach(item => {
            const speed = item.getAttribute('data-speed');
            item.style.transform = `translateY(${scrolled * speed * 0.15}px)`;
        });

        // Orbs Parallax
        const orbs = document.querySelectorAll('.orb');
        orbs.forEach((orb, i) => {
            const speed = (i + 1) * 0.15;
            orb.style.transform = `translate(${scrolled * speed * 0.1}px, ${scrolled * speed * 0.05}px)`;
        });
    });
});
