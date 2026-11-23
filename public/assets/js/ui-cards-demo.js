/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   CARDS PAGE — SPARKLINE CHARTS CONTROLLER
   Developed with premium UI/UX standards
   ui-cards-demo.js — Initializes mini ApexCharts sparklines embedded
   inside KPI stat cards on the UI Cards showcase page.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {

    /**
     * Net Income Sparkline
     * Renders a small upward-trending area chart inside the Net Income KPI card.
     */
    var incomeEl = document.querySelector('#card-income-sparkline');
    if (incomeEl && typeof ApexCharts !== 'undefined') {
        var incomeChart = new ApexCharts(incomeEl, {
            series: [{ name: 'Net Income', data: [45, 51, 46, 58, 50, 62, 55, 72, 65, 79, 70, 85] }],
            chart:  { type: 'area', height: 45, sparkline: { enabled: true } },
            stroke: { curve: 'smooth', width: 2 },
            fill:   { opacity: 0.12, type: 'solid' },
            colors: ['#22C55E'],
            tooltip: { enabled: false }
        });
        incomeChart.render();
    }

    /**
     * Total Return Sparkline
     * Renders a small downward-trending area chart inside the Total Return KPI card.
     */
    var returnEl = document.querySelector('#card-return-sparkline');
    if (returnEl && typeof ApexCharts !== 'undefined') {
        var returnChart = new ApexCharts(returnEl, {
            series: [{ name: 'Total Return', data: [85, 75, 80, 65, 72, 55, 60, 48, 52, 40, 45, 35] }],
            chart:  { type: 'area', height: 45, sparkline: { enabled: true } },
            stroke: { curve: 'smooth', width: 2 },
            fill:   { opacity: 0.12, type: 'solid' },
            colors: ['#EF4444'],
            tooltip: { enabled: false }
        });
        returnChart.render();
    }

});
