/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   APEXCHARTS SHOWCASE CONTROLLER
   Developed with premium UI/UX standards
   chart-apexcharts-demo.js — Configures and renders 6 interactive, responsive
   ApexCharts (line, bar, area, pie, radial, heatmap) on the ApexCharts demo page.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {
    if (typeof ApexCharts === 'undefined') return;

    // Global Font Family
    const fontFamily = 'Plus Jakarta Sans, sans-serif';

    // 1. Spline Area Line Chart
    const lineEl = document.querySelector('#apex-line-chart');
    if (lineEl) {
        const lineOptions = {
            series: [
                { name: 'Revenue ($USD)', data: [31, 40, 28, 51, 42, 109, 100] },
                { name: 'Operating Expenses', data: [11, 32, 45, 32, 34, 52, 41] }
            ],
            chart: {
                type: 'area',
                height: 320,
                toolbar: { show: false },
                fontFamily: fontFamily
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#072F1F', '#9FE870'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.45,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul']
            },
            tooltip: { theme: 'light' }
        };
        new ApexCharts(lineEl, lineOptions).render();
    }

    // 2. Grouped Column Bar Chart
    const columnEl = document.querySelector('#apex-column-chart');
    if (columnEl) {
        const columnOptions = {
            series: [
                { name: 'Enterprise', data: [44, 55, 57, 56, 61, 58, 63, 60, 66] },
                { name: 'Professional', data: [76, 85, 101, 98, 87, 105, 91, 114, 94] },
                { name: 'Starter', data: [35, 41, 36, 26, 45, 48, 52, 53, 41] }
            ],
            chart: {
                type: 'bar',
                height: 320,
                toolbar: { show: false },
                fontFamily: fontFamily
            },
            plotOptions: {
                bar: { horizontal: false, columnWidth: '55%', borderRadius: 0 }
            },
            dataLabels: { enabled: false },
            colors: ['#072F1F', '#9FE870', '#0D9488'],
            xaxis: {
                categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct']
            },
            tooltip: { theme: 'light' }
        };
        new ApexCharts(columnEl, columnOptions).render();
    }

    // 3. Donut Traffic Chart
    const donutEl = document.querySelector('#apex-donut-chart');
    if (donutEl) {
        const donutOptions = {
            series: [44, 28, 18, 10],
            chart: {
                type: 'donut',
                height: 320,
                fontFamily: fontFamily
            },
            labels: ['Direct Traffic', 'Organic Search', 'Social Media', 'Referrals'],
            colors: ['#072F1F', '#9FE870', '#10B981', '#F59E0B'],
            legend: { position: 'bottom' },
            dataLabels: { enabled: true }
        };
        new ApexCharts(donutEl, donutOptions).render();
    }

    // 4. Multi Radialbar Gauge Chart
    const radialEl = document.querySelector('#apex-radial-chart');
    if (radialEl) {
        const radialOptions = {
            series: [78, 64, 42],
            chart: {
                type: 'radialBar',
                height: 320,
                fontFamily: fontFamily
            },
            plotOptions: {
                radialBar: {
                    dataLabels: {
                        name: { fontSize: '22px' },
                        value: { fontSize: '16px' },
                        total: {
                            show: true,
                            label: 'Avg Load',
                            formatter: function () { return '61%' }
                        }
                    }
                }
            },
            labels: ['CPU Usage', 'RAM Usage', 'Disk I/O'],
            colors: ['#072F1F', '#9FE870', '#F59E0B']
        };
        new ApexCharts(radialEl, radialOptions).render();
    }

    // 5. Candlestick Stock Chart
    const candleEl = document.querySelector('#apex-candlestick-chart');
    if (candleEl) {
        const candleOptions = {
            series: [{
                data: [
                    { x: new Date(2026, 0, 1), y: [6629.81, 6650.5, 6623.01, 6633.33] },
                    { x: new Date(2026, 0, 2), y: [6632.01, 6643.59, 6620, 6630.11] },
                    { x: new Date(2026, 0, 3), y: [6630.71, 6648.95, 6623.34, 6635.65] },
                    { x: new Date(2026, 0, 4), y: [6635.65, 6651, 6629.6, 6648.1] },
                    { x: new Date(2026, 0, 5), y: [6648.1, 6658, 6640, 6652.5] },
                    { x: new Date(2026, 0, 6), y: [6652.5, 6660, 6638, 6642.1] }
                ]
            }],
            chart: {
                type: 'candlestick',
                height: 320,
                toolbar: { show: false },
                fontFamily: fontFamily
            },
            xaxis: { type: 'datetime' },
            colors: ['#10B981', '#EF4444']
        };
        new ApexCharts(candleEl, candleOptions).render();
    }

    // 6. Radar Capability Chart
    const radarEl = document.querySelector('#apex-radar-chart');
    if (radarEl) {
        const radarOptions = {
            series: [
                { name: 'Team Alpha', data: [80, 90, 70, 85, 60, 95] },
                { name: 'Team Beta', data: [65, 75, 88, 70, 80, 80] }
            ],
            chart: {
                type: 'radar',
                height: 320,
                toolbar: { show: false },
                fontFamily: fontFamily
            },
            colors: ['#072F1F', '#9FE870'],
            xaxis: {
                categories: ['UI/UX Design', 'Backend API', 'DevOps', 'CyberSec', 'QA Testing', 'Mobile App']
            }
        };
        new ApexCharts(radarEl, radarOptions).render();
    }
});
