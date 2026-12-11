import Chart from 'chart.js/auto';

const brand = {
    ink: '#11110f',
    orange: '#fb5c18',
    muted: '#77766f',
    paper: '#f4f2ed',
    line: 'rgba(17,17,15,.09)',
};

Chart.defaults.font.family = "'DM Sans', sans-serif";
Chart.defaults.font.size = 11;
Chart.defaults.color = brand.muted;

Chart.defaults.plugins.legend.labels.usePointStyle = true;
Chart.defaults.plugins.legend.labels.boxWidth = 7;

function render(element, options) {
    const canvas = element.querySelector('canvas');

    if (!canvas) {
        return;
    }

    if (canvas.__wedoChart) {
        canvas.__wedoChart.destroy();
    }

    const datasets = (options.datasets || []).map((dataset, index) => ({
        ...dataset,
        borderColor: dataset.borderColor || (index === 0 ? brand.orange : brand.ink),
        backgroundColor:
            dataset.backgroundColor ||
            (index === 0 ? 'rgba(251,92,24,.12)' : 'rgba(17,17,15,.06)'),
        borderWidth: dataset.borderWidth ?? 2,
        pointRadius: dataset.pointRadius ?? 2,
        pointHoverRadius: 4,
        tension: 0.35,
        fill: dataset.fill ?? index === 0,
    }));

    canvas.__wedoChart = new Chart(canvas, {
        type: options.type || 'line',
        data: {
            labels: options.labels || [],
            datasets,
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: options.legend ?? datasets.length > 1, position: 'bottom' },
                tooltip: {
                    backgroundColor: brand.ink,
                    padding: 10,
                    titleFont: { size: 11 },
                    bodyFont: { size: 11 },
                    displayColors: false,
                },
            },
            scales: options.doughnut
                ? undefined
                : {
                      x: {
                          grid: { display: false },
                          border: { display: false },
                          ticks: { maxRotation: 0, autoSkipPadding: 18 },
                      },
                      y: {
                          beginAtZero: true,
                          grid: { color: brand.line },
                          border: { display: false },
                          ticks: { precision: 0 },
                      },
                  },
        },
    });
}

window.WedoCharts = { render };
