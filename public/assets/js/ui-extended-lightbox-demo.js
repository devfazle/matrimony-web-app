/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   GLIGHTBOX SHOWCASE CONTROLLER
   Developed with premium UI/UX standards
   ui-extended-lightbox-demo.js — Initializes the GLightbox plugin for
   responsive image galleries and video modal popups on the Lightbox demo page.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {
    if (typeof GLightbox === 'undefined') return;

    // Initialize GLightbox
    const lightbox = GLightbox({
        touchNavigation: true,
        loop: true,
        autoplayVideos: true
    });
});
