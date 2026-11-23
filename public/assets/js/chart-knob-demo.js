/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   JQUERY KNOB SHOWCASE CONTROLLER
   Developed with premium UI/UX standards
   chart-knob-demo.js — Initializes interactive 360-degree rotary dial gauge
   components using jQuery Knob on the Knob Charts demo page.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

$(document).ready(function () {
    if (!$.fn.knob) return;

    // 1. Basic CPU Dial
    $('#knob-cpu').knob({
        width: 140,
        height: 140,
        fgColor: '#072F1F',
        bgColor: '#E2E8F0',
        thickness: 0.18,
        font: 'Plus Jakarta Sans',
        fontWeight: 'bold'
    });

    // 2. Angle Arc Memory Dial
    $('#knob-memory').knob({
        width: 140,
        height: 140,
        fgColor: '#9FE870',
        bgColor: '#072F1F',
        angleOffset: -125,
        angleArc: 250,
        thickness: 0.2,
        font: 'Plus Jakarta Sans',
        fontWeight: 'bold'
    });

    // 3. Cursor Needle Dial
    $('#knob-disk').knob({
        width: 140,
        height: 140,
        fgColor: '#10B981',
        bgColor: '#E2E8F0',
        cursor: 12,
        thickness: 0.2,
        font: 'Plus Jakarta Sans'
    });

    // 4. Step Knob
    $('#knob-goal').knob({
        width: 140,
        height: 140,
        fgColor: '#F59E0B',
        bgColor: '#E2E8F0',
        step: 5,
        thickness: 0.18,
        font: 'Plus Jakarta Sans'
    });

    // 5. ReadOnly Battery Dial
    $('#knob-battery').knob({
        width: 140,
        height: 140,
        fgColor: '#0D9488',
        bgColor: '#E2E8F0',
        readOnly: true,
        thickness: 0.18,
        font: 'Plus Jakarta Sans'
    });

    // 6. Bandwidth Lime Knob
    $('#knob-bandwidth').knob({
        width: 140,
        height: 140,
        fgColor: '#9FE870',
        bgColor: '#F1F5F9',
        thickness: 0.22,
        font: 'Plus Jakarta Sans'
    });
});
