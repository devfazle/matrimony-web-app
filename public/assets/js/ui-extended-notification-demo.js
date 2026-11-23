/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   TOASTIFY NOTIFICATION SHOWCASE CONTROLLER
   Developed with premium UI/UX standards
   ui-extended-notification-demo.js — Configures and triggers Toastify
   toast notifications with various positions, styles, and custom durations.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {
    if (typeof Toastify === 'undefined') return;

    // 1. Success Toast
    document.getElementById('btn-toast-success')?.addEventListener('click', function () {
        Toastify({
            text: "Order #4892 saved successfully!",
            duration: 3000,
            gravity: "top",
            position: "right",
            style: {
                background: "linear-gradient(135deg, #072F1F 0%, #051F14 100%)",
                color: "#9FE870",
                borderRadius: "8px",
                boxShadow: "0 4px 12px rgba(5, 31, 20, 0.25)"
            }
        }).showToast();
    });

    // 2. Warning Toast
    document.getElementById('btn-toast-warning')?.addEventListener('click', function () {
        Toastify({
            text: "Warning: High memory usage detected!",
            duration: 3000,
            gravity: "top",
            position: "right",
            style: {
                background: "linear-gradient(135deg, #F59E0B 0%, #D97706 100%)",
                color: "#FFFFFF",
                borderRadius: "8px"
            }
        }).showToast();
    });

    // 3. Error Toast
    document.getElementById('btn-toast-error')?.addEventListener('click', function () {
        Toastify({
            text: "Error: Could not connect to API server!",
            duration: 3000,
            gravity: "bottom",
            position: "center",
            style: {
                background: "linear-gradient(135deg, #EF4444 0%, #DC2626 100%)",
                color: "#FFFFFF",
                borderRadius: "8px"
            }
        }).showToast();
    });

    // 4. Info Toast
    document.getElementById('btn-toast-info')?.addEventListener('click', function () {
        Toastify({
            text: "New system update available (v2.4.0)",
            duration: 3000,
            gravity: "top",
            position: "left",
            style: {
                background: "linear-gradient(135deg, #0D9488 0%, #0F766E 100%)",
                color: "#FFFFFF",
                borderRadius: "8px"
            }
        }).showToast();
    });
});
