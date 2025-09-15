// Inicialitzar AOS
AOS.init({ duration: 1000, once: true });

// Menú mòbil
const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
mobileMenuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));

// Tema fosc/clar
const themeToggle = document.getElementById('theme-toggle');
themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    themeToggle.textContent = document.body.classList.contains('dark') ? '☀️' : '🌙';
    localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
});

// Carrossel testimonis
const testimonialsCarousel = document.getElementById('testimonials-carousel');
document.querySelectorAll('.testimonial-card').forEach((card, index) => {
    gsap.from(card, { duration: 1, y: 50, opacity: 0, delay: index * 0.2 });
});

// Lazy loading
document.addEventListener('DOMContentLoaded', () => {
    const images = document.querySelectorAll('img.lazy');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.src = entry.target.dataset.src || entry.target.src;
                entry.target.classList.add('loaded');
                observer.unobserve(entry.target);
            }
        });
    });
    images.forEach(img => observer.observe(img));
});

// Fancybox per lightbox
$('[data-fancybox]').fancybox();

// Suport multi-idioma bàsic (exemple)
document.addEventListener('DOMContentLoaded', () => {
    const lang = localStorage.getItem('lang') || 'ca';
    // Aquí pots afegir lògica per canviar text via data-lang attributes
});