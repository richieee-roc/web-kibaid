document.addEventListener('DOMContentLoaded', () => {
    const navLinks = document.querySelectorAll('.site-navbar__link[href^="#"]');

    navLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();

            const targetId = link.getAttribute('href');
            if (!targetId || targetId === '#') {
                return;
            }

            const targetElement = document.querySelector(targetId);
            if (!targetElement) {
                return;
            }

            targetElement.scrollIntoView({
                behavior: 'smooth',
                block: 'start',
            });
        });
    });
});