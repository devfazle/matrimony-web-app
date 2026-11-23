/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   CHART.JS SHOWCASE CONTROLLER
   Developed with premium UI/UX standards
   chart-chartjs-demo.js — Configures and renders 6 interactive Chart.js charts
   (line, bar, doughnut, radar, polar area, bubble) on the Chart.js demo page.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    // Set Global Chart.js Font & Style Defaults
    Chart.defaults.font.family = 'Plus Jakarta Sans, sans-serif';
    Chart.defaults.font.size = 12;
    Chart.defaults.color = '#4A6356';

    // 1. Line / Area Chart
    const lineCtx = document.getElementById('chartjs-line-chart')?.getContext('2d');
    if (lineCtx) {
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                datasets: [
                    {
                        label: 'Active Users (2026)',
                        data: [65, 59, 80, 81, 56, 95, 120],
                        borderColor: '#072F1F',
                        backgroundColor: 'rgba(7, 47, 31, 0.15)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Session Duration (Min)',
                        data: [28, 48, 40, 19, 86, 27, 90],
                        borderColor: '#9FE870',
                        backgroundColor: 'rgba(159, 232, 112, 0.25)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: { grid: { color: 'rgba(11, 19, 15, 0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 2. Square Bar Chart
    const barCtx = document.getElementById('chartjs-bar-chart')?.getContext('2d');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Q1 2026', 'Q2 2026', 'Q3 2026', 'Q4 2026'],
                datasets: [
                    {
                        label: 'North America',
                        data: [45000, 59000, 80000, 81000],
                        backgroundColor: '#072F1F',
                        borderRadius: 0
                    },
                    {
                        label: 'Europe & UK',
                        data: [28000, 48000, 40000, 69000],
                        backgroundColor: '#9FE870',
                        borderRadius: 0
                    },
                    {
                        label: 'Asia Pacific',
                        data: [18000, 32000, 45000, 55000],
                        backgroundColor: '#0D9488',
                        borderRadius: 0
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: { grid: { color: 'rgba(11, 19, 15, 0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 3. Doughnut Chart
    const doughnutCtx = document.getElementById('chartjs-doughnut-chart')?.getContext('2d');
    if (doughnutCtx) {
        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Desktop', 'Mobile App', 'Tablet', 'Smart TV'],
                datasets: [{
                    data: [55, 30, 10, 5],
                    backgroundColor: ['#072F1F', '#9FE870', '#10B981', '#F59E0B'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // 4. Pie Chart
    const pieCtx = document.getElementById('chartjs-pie-chart')?.getContext('2d');
    if (pieCtx) {
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: ['Admin Templates', 'UI Kits', 'Icon Packs', 'Plugins'],
                datasets: [{
                    data: [42, 28, 18, 12],
                    backgroundColor: ['#072F1F', '#9FE870', '#6366F1', '#EC4899'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // 5. Radar Chart
    const radarCtx = document.getElementById('chartjs-radar-chart')?.getContext('2d');
    if (radarCtx) {
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: ['Speed', 'Security', 'Reliability', 'Usability', 'SEO', 'Scalability'],
                datasets: [
                    {
                        label: 'Spark Admin PRO',
                        data: [95, 90, 98, 92, 88, 96],
                        borderColor: '#072F1F',
                        backgroundColor: 'rgba(7, 47, 31, 0.2)'
                    },
                    {
                        label: 'Industry Average',
                        data: [70, 75, 80, 68, 72, 75],
                        borderColor: '#9FE870',
                        backgroundColor: 'rgba(159, 232, 112, 0.25)'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
    }

    // 6. Polar Area Chart
    const polarCtx = document.getElementById('chartjs-polar-chart')?.getContext('2d');
    if (polarCtx) {
        new Chart(polarCtx, {
            type: 'polarArea',
            data: {
                labels: ['Customer Support', 'Feature Set', 'UI Aesthetics', 'Performance', 'Pricing'],
                datasets: [{
                    data: [88, 94, 98, 90, 85],
                    backgroundColor: [
                        'rgba(7, 47, 31, 0.8)',
                        'rgba(159, 232, 112, 0.8)',
                        'rgba(13, 148, 136, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(99, 102, 241, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
