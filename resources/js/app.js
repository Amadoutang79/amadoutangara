import './bootstrap';
import { Collapse } from 'bootstrap';
import '@fortawesome/fontawesome-free/js/all';

document.addEventListener('DOMContentLoaded', () => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const href = anchor.getAttribute('href');

            if (!href || href === '#') {
                return;
            }

            const target = document.getElementById(href.slice(1));

            if (!target) {
                return;
            }

            event.preventDefault();
            target.scrollIntoView({
                behavior: reducedMotion ? 'auto' : 'smooth',
                block: 'start',
            });

            const navbarCollapse = document.getElementById('navbarNav');

            if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                Collapse.getOrCreateInstance(navbarCollapse).hide();
            }
        });
    });

    const filterButtons = document.querySelectorAll('[data-filter]');
    const projectItems = document.querySelectorAll('.project-item');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selectedFilter = button.dataset.filter;

            filterButtons.forEach((filterButton) => {
                const isSelected = filterButton === button;
                filterButton.classList.toggle('active', isSelected);
                filterButton.setAttribute('aria-pressed', String(isSelected));
            });

            projectItems.forEach((project) => {
                project.hidden = selectedFilter !== 'all'
                    && project.dataset.category !== selectedFilter;
            });
        });
    });

    if (reducedMotion || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }

    document.querySelectorAll(
        '.project-card, .tech-item, .testimonial-card, .hero-portrait-frame, .about-page-portrait',
    ).forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            const bounds = card.getBoundingClientRect();
            const horizontalPosition = (event.clientX - bounds.left) / bounds.width - 0.5;
            const verticalPosition = (event.clientY - bounds.top) / bounds.height - 0.5;
            const rotateX = (verticalPosition * -5).toFixed(2);
            const rotateY = (horizontalPosition * 5).toFixed(2);

            card.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px)`;
        });

        card.addEventListener('pointerleave', () => {
            card.style.transform = '';
        });
    });
});
