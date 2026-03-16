/**
 * PROJECT: <?= $domainTitle ?>
 * ROLE: AI Web Design Assistant
 * STACK: GSAP, Three.js, AOS
 */

document.addEventListener('DOMContentLoaded', () => {
    console.log('⚡ Initializing engine for <?= $fullDomain ?>...');

    // --- 1. ПРОВЕРКА БИБЛИОТЕК ---
    const hasGSAP = typeof gsap !== 'undefined';
    const hasTHREE = typeof THREE !== 'undefined';
    const hasAOS = typeof AOS !== 'undefined';

    if (hasGSAP) gsap.registerPlugin(ScrollTrigger);
    if (hasAOS) AOS.init({ duration: 1000, once: true, offset: 50 });

    // --- 2. МОБИЛЬНОЕ МЕНЮ ---
    const initNavigation = () => {
        const burger = document.querySelector('.burger');
        const menu = document.querySelector('#mobile-menu');
        const links = document.querySelectorAll('.mobile-link');

        if (!burger || !menu) return;

        const toggleMenu = () => {
            burger.classList.toggle('active');
            menu.classList.toggle('active');
            document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
        };

        burger.addEventListener('click', toggleMenu);
        links.forEach(link => link.addEventListener('click', toggleMenu));
    };

    // --- 3. HERO: THREE.JS BACKGROUND ---
    const initHero3D = () => {
        const container = document.getElementById('hero-canvas-container');
        if (!container || !hasTHREE) return;

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, container.offsetWidth / container.offsetHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });

        renderer.setSize(container.offsetWidth, container.offsetHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        container.appendChild(renderer.domElement);

        // Частицы
        const geometry = new THREE.BufferGeometry();
        const count = 2500;
        const positions = new Float32Array(count * 3);

        for (let i = 0; i < count * 3; i++) {
            positions[i] = (Math.random() - 0.5) * 10;
        }

        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        const material = new THREE.PointsMaterial({
            size: 0.015,
            color: 0x555555,
            transparent: true,
            opacity: 0.8
        });

        const points = new THREE.Points(geometry, material);
        scene.add(points);
        camera.position.z = 3;

        // Mouse interaction for Hero
        let mouseX = 0, mouseY = 0;
        window.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX / window.innerWidth - 0.5) * 0.5;
            mouseY = (e.clientY / window.innerHeight - 0.5) * 0.5;
        });

        const animate = () => {
            requestAnimationFrame(animate);
            points.rotation.y += 0.001;
            points.rotation.x += 0.0005;
            // Плавное следование за мышью
            camera.position.x += (mouseX - camera.position.x) * 0.05;
            camera.position.y += (-mouseY - camera.position.y) * 0.05;
            camera.lookAt(scene.position);
            renderer.render(scene, camera);
        };
        animate();

        window.addEventListener('resize', () => {
            camera.aspect = container.offsetWidth / container.offsetHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(container.offsetWidth, container.offsetHeight);
        });
    };

    // --- 4. GSAP: ВХОДНЫЕ АНИМАЦИИ (HERO + STRATEGIES) ---
    const initAnimations = () => {
        if (!hasGSAP) return;

        // Hero Text
        const heroTl = gsap.timeline({ delay: 0.2 });
        heroTl.from('.hero__title', { y: 60, opacity: 0, duration: 1.2, ease: "power4.out" })
              .from('.hero__description', { y: 30, opacity: 0, duration: 1, ease: "power3.out" }, "-=0.8")
              .from('.hero__actions', { y: 20, opacity: 0, duration: 0.8, ease: "power3.out" }, "-=0.6");

        // Strategies Parallax Cards
        gsap.utils.toArray('.strategy-card').forEach(card => {
            const speed = card.dataset.speed || 1.2;
            gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: "top bottom",
                    end: "bottom top",
                    scrub: true
                },
                y: 100 * speed,
                opacity: 0.5
            });
        });
    };

    // --- 5. SERVICES: MAGNETIC GLOW ---
    const initServicesGlow = () => {
        const servicesSection = document.querySelector('.services');
        const glow = document.getElementById('services-glow');
        if (!servicesSection || !glow || !hasGSAP) return;

        servicesSection.addEventListener('mousemove', (e) => {
            const rect = servicesSection.getBoundingClientRect();
            gsap.to(glow, {
                x: (e.clientX - rect.left) - 250,
                y: (e.clientY - rect.top) - 250,
                duration: 1,
                ease: "power2.out"
            });
        });
    };

    // --- 6. EXPERTISE: COUNTERS ---
    const initExpertise = () => {
        const counters = document.querySelectorAll('.expertise__number');
        if (!counters.length || !hasGSAP) {
            // Fallback: просто показываем цифры, если GSAP нет
            counters.forEach(c => c.innerText = c.dataset.target);
            return;
        }

        counters.forEach(counter => {
            const target = +counter.dataset.target;
            gsap.to(counter, {
                innerText: target,
                duration: 2.5,
                snap: { innerText: 1 },
                scrollTrigger: {
                    trigger: counter,
                    start: "top 90%",
                }
            });
        });
    };

    // --- 7. CONTACT FORM & CAPTCHA ---
    const initContactForm = () => {
        const form = document.getElementById('ajax-form');
        const phoneInput = document.getElementById('phone-input');
        const captchaLabel = document.getElementById('captcha-label');
        const captchaInput = document.getElementById('captcha-input');
        const successMsg = document.getElementById('form-success');

        if (!form) return;

        // Phone validation (only digits)
        phoneInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^\d+]/g, '');
        });

        // Math Captcha
        const n1 = Math.floor(Math.random() * 10) + 1;
        const n2 = Math.floor(Math.random() * 10) + 1;
        if (captchaLabel) captchaLabel.innerText = `Сколько будет ${n1} + ${n2}?`;

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            if (parseInt(captchaInput.value) !== (n1 + n2)) {
                alert('Неверный ответ капчи!');
                return;
            }

            const btn = form.querySelector('button');
            btn.disabled = true;
            btn.innerText = 'Отправка...';

            // Simulate AJAX
            setTimeout(() => {
                form.reset();
                successMsg.style.display = 'block';
                btn.innerText = 'Отправлено';
                setTimeout(() => {
                    successMsg.style.display = 'none';
                    btn.disabled = false;
                    btn.innerText = 'Отправить запрос';
                }, 4000);
            }, 1500);
        });
    };

    // --- 8. COOKIE POPUP ---
    const initCookies = () => {
        const popup = document.getElementById('cookie-popup');
        const acceptBtn = document.getElementById('cookie-accept');
        if (!popup || !acceptBtn) return;

        if (!localStorage.getItem('cookies_accepted')) {
            setTimeout(() => popup.classList.add('active'), 2000);
        }

        acceptBtn.addEventListener('click', () => {
            localStorage.setItem('cookies_accepted', 'true');
            popup.classList.remove('active');
        });
    };

    // --- ЗАПУСК ВСЕХ МОДУЛЕЙ ---
    try {
        initNavigation();
        initHero3D();
        initAnimations();
        initServicesGlow();
        initExpertise();
        initContactForm();
        initCookies();
    } catch (err) {
        console.error('CRITICAL ERROR during initialization:', err);
    }
});