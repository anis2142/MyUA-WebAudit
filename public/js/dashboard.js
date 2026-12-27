(() => {
    const canvas = document.getElementById('ua-ranking-canvas');
    const container = document.getElementById('ua-ranking-chart');
    const fallback = document.getElementById('ua-ranking-fallback');

    // Retain the accessible HTML ranking if Chart.js is unavailable.
    if (!canvas || !container || !fallback || typeof Chart === 'undefined') {
        return;
    }

    try {
        const rows = JSON.parse(canvas.dataset.ranking);
        if (!rows.length) return;

        container.hidden = false;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: rows.map(row => row.label),
                datasets: [{
                    label: 'Audit index',
                    data: rows.map(row => row.score),
                    backgroundColor: rows.map(row => row.color),
                    borderRadius: 5,
                    borderSkipped: false,
                    maxBarThickness: 20
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : undefined,
                scales: {
                    x: {
                        min: 0, max: 5,
                        ticks: { stepSize: 1, color: '#54677f' },
                        grid: { color: '#e5ebf2' },
                        border: { display: false }
                    },
                    y: {
                        ticks: { color: '#162c46', font: { weight: '600' } },
                        grid: { display: false },
                        border: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            title: items => rows[items[0].dataIndex].name,
                            label: item => 'Index: ' + item.parsed.x.toFixed(2) + ' / 5.00',
                            afterLabel: item => rows[item.dataIndex].cluster
                        }
                    }
                }
            }
        });

        // Keep the exact ranking available through an expandable table.
        fallback.open = false;
    } catch (error) {
        container.hidden = true;
    }
})();
