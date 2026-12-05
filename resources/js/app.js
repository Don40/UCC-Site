const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

const pad = (n) => String(n).padStart(2, '0');
const isoDate = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;

function initMobileMenu() {
    const toggle = document.querySelector('[data-menu-toggle]');
    const panel = document.querySelector('[data-mobile-menu]');
    if (!toggle || !panel) return;

    toggle.addEventListener('click', () => {
        const open = panel.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', String(open));
    });

    panel.querySelectorAll('[data-submenu-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const submenu = button.nextElementSibling;
            const open = submenu.classList.toggle('hidden') === false;
            button.setAttribute('aria-expanded', String(open));
        });
    });
}

function initSlider(root) {
    const slides = [...root.querySelectorAll('[data-slide]')];
    const dots = [...root.querySelectorAll('[data-slide-to]')];
    if (slides.length === 0) return;

    let current = 0;
    let timer = null;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.classList.toggle('opacity-100', i === current);
            slide.classList.toggle('opacity-0', i !== current);
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-white', i === current);
            dot.classList.toggle('bg-white/50', i !== current);
        });
    };

    const start = () => {
        stop();
        timer = setInterval(() => show(current + 1), 6000);
    };
    const stop = () => clearInterval(timer);

    root.querySelector('[data-slide-prev]')?.addEventListener('click', () => {
        show(current - 1);
        start();
    });
    root.querySelector('[data-slide-next]')?.addEventListener('click', () => {
        show(current + 1);
        start();
    });
    dots.forEach((dot, i) => dot.addEventListener('click', () => {
        show(i);
        start();
    }));

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);

    show(0);
    start();
}

function initCalendar(root) {
    const events = JSON.parse(root.dataset.events || '[]');
    const eventMap = {};

    events.forEach((event) => {
        const from = new Date(`${event.from}T00:00:00`);
        const to = new Date(`${event.to}T00:00:00`);
        for (let d = new Date(from); d <= to; d.setDate(d.getDate() + 1)) {
            const key = isoDate(d);
            (eventMap[key] ??= []).push(event.occasion);
        }
    });

    const today = new Date();
    let year = today.getFullYear();
    let month = today.getMonth();

    const title = root.querySelector('[data-calendar-title]');
    const grid = root.querySelector('[data-calendar-days]');

    const render = () => {
        title.textContent = `${monthNames[month]} ${year}`;
        grid.innerHTML = '';

        const firstDay = new Date(year, month, 1);
        const offset = (firstDay.getDay() + 6) % 7;
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < offset; i++) {
            grid.appendChild(document.createElement('div'));
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const key = isoDate(date);
            const holidays = eventMap[key];
            const cell = document.createElement('div');

            cell.textContent = day;
            cell.className = 'flex aspect-square items-center justify-center rounded-md text-sm';

            if (holidays) {
                cell.className += ' bg-accent/25 font-semibold text-brand';
                cell.title = holidays.join(', ');
            } else {
                cell.className += ' text-slate-700';
            }

            if (key === isoDate(today)) {
                cell.className += ' ring-2 ring-brand';
            }

            grid.appendChild(cell);
        }
    };

    root.querySelector('[data-calendar-prev]').addEventListener('click', () => {
        month--;
        if (month < 0) {
            month = 11;
            year--;
        }
        render();
    });

    root.querySelector('[data-calendar-next]').addEventListener('click', () => {
        month++;
        if (month > 11) {
            month = 0;
            year++;
        }
        render();
    });

    render();
}

document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    document.querySelectorAll('[data-slider]').forEach(initSlider);
    document.querySelectorAll('[data-calendar]').forEach(initCalendar);
});
