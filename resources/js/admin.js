// Admin dashboard: dialogs, delete confirmations and charts.
// Behaviour is wired through data- attributes, so the page needs no inline JavaScript.
import Chart from 'chart.js/auto';

const colors = {
    ink: '#16205A',
    inkSoft: '#4A5482',
    paperDeep: '#E7EBF3',
    saffron: '#F4A21D',
    seal: '#1E7A52',
};

function openModal(modal) {
    modal.classList.replace('hidden', 'flex');
    modal.querySelector('select, input:not([type=hidden])')?.focus();
}

function closeModal(modal) {
    modal.classList.replace('flex', 'hidden');
}

function fillEditForm(lead) {
    const form = document.getElementById('editForm');
    for (const field of ['category', 'name', 'phone', 'state']) {
        form.elements[field].value = lead[field] ?? '';
    }
    form.action = `${form.dataset.baseAction}/${encodeURIComponent(lead.id)}`;
}

document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-open-modal]');
    if (opener) {
        if (opener.dataset.lead) fillEditForm(JSON.parse(opener.dataset.lead));
        openModal(document.getElementById(opener.dataset.openModal));
        return;
    }

    const closer = event.target.closest('[data-close-modal]');
    if (closer) {
        closeModal(closer.closest('[data-modal]'));
        return;
    }

    // A click on the dimmed backdrop itself closes the dialog.
    if (event.target.matches('[data-modal]')) closeModal(event.target);
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') document.querySelectorAll('[data-modal]').forEach(closeModal);
});

document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});

function readChartData() {
    const el = document.getElementById('chart-data');
    return el ? JSON.parse(el.textContent) : null;
}

const data = readChartData();
if (data) {
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    Chart.defaults.color = colors.inkSoft;

    const dateCanvas = document.getElementById('dateChart');
    if (dateCanvas) {
        new Chart(dateCanvas, {
            type: 'bar',
            data: {
                labels: Object.keys(data.byDate),
                datasets: [{
                    label: 'Submissions',
                    data: Object.values(data.byDate),
                    backgroundColor: colors.ink,
                    hoverBackgroundColor: colors.saffron,
                    borderRadius: 6,
                    maxBarThickness: 40,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: colors.paperDeep }, border: { display: false } },
                },
            },
        });
    }

    const stateCanvas = document.getElementById('stateChart');
    if (stateCanvas) {
        new Chart(stateCanvas, {
            type: 'doughnut',
            data: {
                labels: Object.keys(data.byState),
                datasets: [{
                    data: Object.values(data.byState),
                    backgroundColor: [colors.ink, colors.saffron, colors.seal, '#6A78B8', '#C9CFE3'],
                    borderColor: '#FFFFFF',
                    borderWidth: 2,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, boxHeight: 12, padding: 14 } } },
            },
        });
    }
}
