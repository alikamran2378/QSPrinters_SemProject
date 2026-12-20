
document.addEventListener('DOMContentLoaded', function () {

    const navbar = document.getElementById('mainNav');
    const backToTop = document.getElementById('backToTop');
    const menu = document.getElementById('navMenu');

    // 1. Image fallback
    document.querySelectorAll('img[data-fallback]').forEach(function (img) {
        img.addEventListener('error', function () {
            if (img.src !== img.dataset.fallback) {
                img.src = img.dataset.fallback;
            }
        }, { once: true });
    });

    // 2. Navbar and Back to Top on scroll
    function handleScroll() {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
        backToTop.classList.toggle('show', window.scrollY > 500);
    }

    window.addEventListener('scroll', handleScroll);
    handleScroll();

    // Back to Top button
    backToTop.addEventListener('click', function () {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // 3. Smooth scrolling and mobile menu
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {

            const id = link.getAttribute('href');

            if (id.length > 1 && document.querySelector(id)) {
                e.preventDefault();

                document.querySelector(id).scrollIntoView({
                    behavior: 'smooth'
                });

                if (menu.classList.contains('show')) {
                    bootstrap.Collapse.getOrCreateInstance(menu).hide();
                }

            } else if (id === '#') {
                e.preventDefault();
            }
        });
    });

    // 4. Active navbar link
    const sectionIds = [
    'home',
    'about',
    'services',
    'reviews',
    'order-tracking',
    'contact'
    ];   
    const navLinks = document.querySelectorAll('#navMenu .nav-link');

    function setActiveLink() {
        let current = 'home';

        sectionIds.forEach(function (id) {
            const section = document.getElementById(id);

            if (section && window.scrollY >= section.offsetTop - 140) {
                current = id;
            }
        });

        navLinks.forEach(function (link) {
            link.classList.toggle(
                'active',
                link.getAttribute('href') === '#' + current
            );
        });
    }

    window.addEventListener('scroll', setActiveLink);
    setActiveLink();

    // 5. Animated counters
    function runCounter(element) {
        const target = Number(element.dataset.target);
        const duration = 1800;
        const start = performance.now();

        function updateCounter(now) {
            const progress = Math.min((now - start) / duration, 1);

            element.textContent = Math.floor(progress * target);

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            }
        }

        requestAnimationFrame(updateCounter);
    }

    const statsObserver = new IntersectionObserver(function (entries, observer) {

        entries.forEach(function (entry) {
            if (entry.isIntersecting) {

                entry.target.querySelectorAll('.counter').forEach(runCounter);

                observer.unobserve(entry.target);
            }
        });

    }, { threshold: 0.4 });

    statsObserver.observe(document.getElementById('stats'));

});
