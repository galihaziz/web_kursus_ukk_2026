import './bootstrap';

const menuToggle = document.querySelector('[data-menu-toggle]');
const menuClose = document.querySelector('[data-menu-close]');

menuToggle?.addEventListener('click', () => {
    document.body.classList.toggle('menu-open');
});

menuClose?.addEventListener('click', () => {
    document.body.classList.remove('menu-open');
});

document.querySelectorAll('[data-course-filter]').forEach((button) => {
    button.addEventListener('click', () => {
        const filter = button.dataset.courseFilter;

        document.querySelectorAll('[data-course-filter]').forEach((item) => {
            item.classList.toggle('is-selected', item === button);
        });

        document.querySelectorAll('[data-course-card]').forEach((card) => {
            const matches = filter === 'all'
                || card.dataset.level === filter
                || card.dataset.format === filter;

            card.hidden = !matches;
        });
    });
});
