import ApexCharts from 'apexcharts';

const data = window.dashboardData ?? { monthlySales: { labels: [], values: [] }, sparklines: {}, labels: {} };
const money = (value) => Number(value).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 });

function sparkline(selector, values, { type = 'area', color = '#537AEF' } = {}) {
    const element = document.querySelector(selector);

    if (!element) {
        return;
    }

    new ApexCharts(element, {
        chart: { type, height: 45, sparkline: { enabled: true }, animations: { enabled: false } },
        series: [{ data: values }],
        stroke: { width: type === 'bar' ? 0 : 2, curve: 'smooth' },
        fill: { opacity: type === 'bar' ? 1 : 0.15 },
        plotOptions: { bar: { columnWidth: '60%', borderRadius: 2 } },
        colors: [color],
        tooltip: { enabled: false },
    }).render();
}

sparkline('#spark-units', data.sparklines.units ?? []);
sparkline('#spark-customers', data.sparklines.customers ?? [], { type: 'bar', color: '#ef6a6a' });
sparkline('#spark-sales', data.sparklines.sales ?? []);
sparkline('#spark-returns', data.sparklines.returns ?? [], { type: 'bar' });

const monthly = document.querySelector('#monthly-sales');

if (monthly) {
    new ApexCharts(monthly, {
        chart: { type: 'bar', height: 307, parentHeightOffset: 0, toolbar: { show: false } },
        colors: ['#537AEF'],
        series: [{ name: data.labels.revenue ?? 'Revenue', data: data.monthlySales.values }],
        plotOptions: { bar: { columnWidth: '50%', borderRadius: 4, borderRadiusApplication: 'end' } },
        grid: { strokeDashArray: 4, padding: { top: -20, right: 0, bottom: -4 } },
        xaxis: { categories: data.monthlySales.labels, axisTicks: { color: '#f0f4f7' } },
        yaxis: { labels: { formatter: money } },
        tooltip: { theme: 'light', y: { formatter: money } },
        dataLabels: { enabled: false },
        legend: { show: false },
    }).render();
}
