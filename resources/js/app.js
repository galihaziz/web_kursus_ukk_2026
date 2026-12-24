import './bootstrap';

const menuToggle = document.querySelector('[data-menu-toggle]');
const menuClose = document.querySelector('[data-menu-close]');

// Buka menu
menuToggle?.addEventListener('click', () => {
    document.body.classList.toggle('menu-open');
});

// Tutup menu
menuClose?.addEventListener('click', () => {
    document.body.classList.remove('menu-open');
});

// Siapkan filter
document.querySelectorAll('[data-course-filter]').forEach((button) => {
    // Filter kursus
    button.addEventListener('click', () => {
        const filter = button.dataset.courseFilter;

        // Tandai filter
        document.querySelectorAll('[data-course-filter]').forEach((item) => {
            item.classList.toggle('is-selected', item === button);
        });

        // Saring kursus
        document.querySelectorAll('[data-course-card]').forEach((card) => {
            const matches = filter === 'all'
                || card.dataset.level === filter
                || card.dataset.format === filter;

            card.hidden = !matches;
        });
    });

    // Atur tab kursus
    document.querySelectorAll('[data-course-tab]').forEach((tab) => {
        // Ganti tab aktif
        tab.addEventListener('click', () => {
            // Sinkronkan tab
            document.querySelectorAll('[data-course-tab]').forEach((item) => {
                const active = item === tab;

                item.setAttribute('aria-selected', String(active));
                item.classList.toggle('!bg-[#E9EDFF]', active);
                item.classList.toggle('!text-[#365EF4]', active);
                item.classList.toggle('!font-semibold', active);
                item.classList.toggle('!bg-[#F0F0EE]', !active);
                item.classList.toggle('!text-slate-500', !active);
                item.classList.toggle('!font-medium', !active);
            });

            // Tampilkan panel
            document.querySelectorAll('[data-course-panel]').forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.coursePanel !== tab.dataset.courseTab);
            });
        });
    });
});
