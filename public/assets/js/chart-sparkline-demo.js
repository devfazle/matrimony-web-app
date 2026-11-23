/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   JQUERY SPARKLINE SHOWCASE CONTROLLER
   Developed with premium UI/UX standards
   chart-sparkline-demo.js — Initializes micro-charts (line, bar, tristate,
   bullet, pie, discrete) using jQuery Sparkline on the Sparkline demo page.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

$(document).ready(function () {
    if (!$.fn.sparkline) return;

    // Helper options for responsive rendering
    const lineOptions1 = {
        type: 'line',
        width: '260',
        height: '80',
        lineColor: '#072F1F',
        fillColor: 'rgba(7, 47, 31, 0.15)',
        lineWidth: 2.5,
        spotColor: '#9FE870',
        minSpotColor: '#EF4444',
        maxSpotColor: '#10B981',
        spotRadius: 3.5,
        highlightLineColor: '#072F1F'
    };

    const lineOptions2 = {
        type: 'line',
        width: '260',
        height: '80',
        lineColor: '#9FE870',
        fillColor: 'rgba(159, 232, 112, 0.25)',
        lineWidth: 2.5,
        spotColor: '#072F1F',
        spotRadius: 3.5
    };

    const barOptions1 = {
        type: 'bar',
        height: '80',
        barWidth: 10,
        barSpacing: 5,
        barColor: '#072F1F'
    };

    const barOptions2 = {
        type: 'bar',
        height: '80',
        barWidth: 10,
        barSpacing: 5,
        barColor: '#9FE870'
    };

    const tristateOptions = {
        type: 'tristate',
        height: '80',
        barWidth: 12,
        barSpacing: 6,
        posBarColor: '#10B981',
        negBarColor: '#EF4444',
        zeroBarColor: '#94A3B8'
    };

    const bulletOptions = {
        type: 'bullet',
        height: '48',
        width: '100%',
        targetColor: '#EF4444',
        targetWidth: 4,
        performanceColor: '#072F1F',
        rangeColors: ['#E2E8F0', '#CBD5E1', '#9FE870']
    };

    const pieOptions = {
        type: 'pie',
        width: '90',
        height: '90',
        sliceColors: ['#072F1F', '#9FE870', '#10B981', '#F59E0B']
    };

    const discreteOptions = {
        type: 'discrete',
        width: '240',
        height: '80',
        lineColor: '#072F1F',
        thresholdValue: 5,
        thresholdColor: '#EF4444'
    };

    $('#sparkline-line-1').sparkline([5, 8, 12, 10, 15, 18, 16, 22, 20, 25], lineOptions1);
    $('#sparkline-line-2').sparkline([18, 15, 20, 25, 22, 30, 28, 35, 32, 40], lineOptions2);
    $('#sparkline-bar-1').sparkline([4, 6, 8, 10, 7, 12, 15, 11, 14, 18], barOptions1);
    $('#sparkline-bar-2').sparkline([10, 14, 8, 12, 16, 20, 15, 22, 18, 25], barOptions2);
    $('#sparkline-tristate').sparkline([1, 1, 0, 1, -1, -1, 1, 0, 1, 1, -1, 1], tristateOptions);
    $('#sparkline-bullet-1').sparkline([135, 150, 80, 120, 160], bulletOptions);
    $('#sparkline-pie-1').sparkline([45, 30, 15, 10], pieOptions);
    $('#sparkline-discrete').sparkline([4, 6, 7, 7, 4, 3, 2, 1, 4, 4, 5, 6, 7, 6, 5, 8, 9, 8], discreteOptions);
});
