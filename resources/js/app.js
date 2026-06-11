/* =================================================
   DESIGNCONNECT — home.js
   ================================================= */

document.addEventListener('DOMContentLoaded', function () {

    /* -------------------------------------------------
       NAVBAR — scroll shrink & active link highlight
    ------------------------------------------------- */

    const navbar = document.querySelector('.custom-navbar');

    function handleNavbarScroll() {
        if (window.scrollY > 40) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', handleNavbarScroll, { passive: true });
    handleNavbarScroll();


    /* -------------------------------------------------
       NAVBAR — active link on scroll (IntersectionObserver)
    ------------------------------------------------- */

    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-pills-wrap .nav-link');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    navLinks.forEach((link) => {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === '#' + entry.target.id) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        },
        { rootMargin: '-40% 0px -55% 0px' }
    );

    sections.forEach((section) => observer.observe(section));


    /* -------------------------------------------------
       FAQ — accordion toggle
    ------------------------------------------------- */

    document.querySelectorAll('.faq-question').forEach(function (question) {
        question.addEventListener('click', function () {
            const item = this.closest('.faq-item');
            const isOpen = item.classList.contains('open');

            // close all
            document.querySelectorAll('.faq-item').forEach((i) => i.classList.remove('open'));

            // open clicked if it was closed
            if (!isOpen) {
                item.classList.add('open');
            }
        });
    });

});