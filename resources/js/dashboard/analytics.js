/**
 * Analytics Dashboard Logic
 * يستقبل البيانات من المتغير window.analyticsData المعرف في ملف Blade
 */

document.addEventListener('DOMContentLoaded', function() {
    // التحقق من وجود البيانات
    if (!window.analyticsData) return;

    const data = window.analyticsData;

    // --- 1. Total Users Sparkline ---
    var totalUsersOption = {
        series: [{
            data: data.chartSeries // Data from Controller
        }],
        chart: {
            type: 'area',
            height: 80,
            sparkline: {
                enabled: true
            },
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        fill: {
            opacity: 0.3
        },
        colors: ['#4361ee'],
        tooltip: {
            fixed: {
                enabled: false
            },
            x: {
                show: false
            },
            y: {
                title: {
                    formatter: function(seriesName) {
                        return 'Users: ';
                    }
                }
            },
            marker: {
                show: false
            }
        }
    };
    if (document.querySelector("#total-users")) {
        new ApexCharts(document.querySelector("#total-users"), totalUsersOption).render();
    }

    // --- 2. Paid Visits / New Customers Sparkline ---
    var paidVisitsOption = {
        series: [{
            data: data.chartSeries.slice().reverse() // Reverse data for demo/visual difference
        }],
        chart: {
            type: 'area',
            height: 80,
            sparkline: {
                enabled: true
            },
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        colors: ['#e7515a'],
        fill: {
            opacity: 0.3
        },
        tooltip: {
            fixed: {
                enabled: false
            },
            x: {
                show: false
            },
            y: {
                title: {
                    formatter: function(seriesName) {
                        return 'New: ';
                    }
                }
            },
            marker: {
                show: false
            }
        }
    };
    if (document.querySelector("#paid-visits")) {
        new ApexCharts(document.querySelector("#paid-visits"), paidVisitsOption).render();
    }

    // --- 3. Main Unique Visits Chart ---
    var uniqueVisitsOption = {
        series: [{
            name: data.lang.new_customers,
            data: data.chartSeries
        }],
        chart: {
            height: 350,
            type: 'bar',
            toolbar: {
                show: false
            }
        },
        colors: ['#5c1ac3', '#ffbb44'],
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                borderRadius: 4 // Modern rounded corners
            },
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: data.chartLabels,
        },
        yaxis: {
            title: {
                text: data.lang.count
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " " + data.lang.customer
                }
            }
        }
    };
    if (document.querySelector("#uniqueVisits")) {
        new ApexCharts(document.querySelector("#uniqueVisits"), uniqueVisitsOption).render();
    }
});
