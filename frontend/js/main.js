/* ============================================================
   main.js — ProfilSite landing page
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* Scroll reveal */
    var obs = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                obs.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(function (el) {
        obs.observe(el);
    });

    /* Navbar scrolled */
    var navbar = document.getElementById('navbar');
    window.addEventListener('scroll', function () {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    /* Navbar active link */
    var sections = document.querySelectorAll('section[id]');
    var navLinks = document.querySelectorAll('.nav-links .nav-link');

    window.addEventListener('scroll', function () {
        var current = '';
        sections.forEach(function (s) {
            if (window.scrollY >= s.offsetTop - 100) {
                current = s.getAttribute('id');
            }
        });
        navLinks.forEach(function (a) {
            a.classList.toggle('active', a.getAttribute('href') === '#' + current);
        });
    }, { passive: true });
// Masquer/afficher navbar au scroll
let lastScroll = 0;
window.addEventListener('scroll', function() {
    const currentScroll = window.scrollY;
    const navbar = document.getElementById('navbar');
    if (!navbar) return;

    if (currentScroll > lastScroll && currentScroll > 100) {
        navbar.style.transform = 'translateY(-100%)';
        navbar.style.transition = 'transform 0.3s ease';
    } else {
        navbar.style.transform = 'translateY(0)';
    }
    lastScroll = currentScroll;
});
});
