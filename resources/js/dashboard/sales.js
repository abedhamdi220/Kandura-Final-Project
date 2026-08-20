/**
 * Sales Dashboard Logic
 * يستقبل البيانات من المتغير window.salesData
 */

document.addEventListener('DOMContentLoaded', function() {
    if (!window.salesData) return;

    const data = window.salesData;

    // 1. Monthly Revenue Chart (Bar)
    var revenueOption = {
        series: [{
            name: data.lang.income,
            data: data.revenueData
        }],
        chart: {
            type: 'area',
            height: 350,
            toolbar: { show: false }
        },
        stroke: { curve: 'smooth', width: 2 },
        fill: { opacity: 0.3, type: 'gradient' },
        xaxis: {
            categories: data.revenueLabels,
        },
        colors: ['#1b55e2'],
        yaxis: {
            labels: {
                formatter: function(value) { return value >= 1000 ? (value / 1000).toFixed(1) + "k" : value; }
            }
        }
    };
    if (document.querySelector("#revenueMonthly")) {
        new ApexCharts(document.querySelector("#revenueMonthly"), revenueOption).render();
    }

    // 2. Sales Overview Donut (Status)
    var salesOverviewOption = {
        series: data.ordersStatusData,
        labels: data.ordersStatusLabels,
        chart: {
            type: 'donut',
            height: 350,
        },
        responsive: [{
            breakpoint: 480,
            options: { chart: { width: 200 }, legend: { position: 'bottom' } }
        }]
    };
    if (document.querySelector("#chart-2")) {
        new ApexCharts(document.querySelector("#chart-2"), salesOverviewOption).render();
    }

    // 3. Daily Sales Sparkline
    var dailySalesOption = {
        series: [{
            name: 'Sales',
            data: data.dailySalesData
        }],
        chart: {
            type: 'bar',
            height: 100,
            sparkline: { enabled: true },
        },
        colors: ['#e2a03f'],
        plotOptions: { bar: { columnWidth: '50%', borderRadius: 4 } },
        labels: data.dailySalesLabels,
        tooltip: {
            fixed: { enabled: false },
            x: { show: true },
            y: { title: { formatter: function (seriesName) { return 'AED '; } } }
        }
    };
    if (document.querySelector("#daily-sales")) {
        new ApexCharts(document.querySelector("#daily-sales"), dailySalesOption).render();
    }
});
