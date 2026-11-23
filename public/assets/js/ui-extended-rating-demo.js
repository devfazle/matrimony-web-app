/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   RATER-JS STAR RATING SHOWCASE CONTROLLER
   Developed with premium UI/UX standards
   ui-extended-rating-demo.js — Initializes interactive star rating widgets
   using the rater-js library across multiple rating demo components.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {
    if (typeof raterJs !== 'undefined') {
        // 1. Basic Interactive Rating
        const rating1 = raterJs({
            element: document.querySelector("#rater-basic"),
            starSize: 32,
            rateCallback: function rateCallback(rating, done) {
                this.setRating(rating);
                const valEl = document.getElementById('rater-basic-val');
                if (valEl) valEl.innerText = rating + ' / 5 Stars';
                done();
            }
        });

        // 2. Preset 4.5 Stars Rating
        const rating2 = raterJs({
            element: document.querySelector("#rater-preset"),
            starSize: 32,
            rating: 4.5,
            rateCallback: function rateCallback(rating, done) {
                this.setRating(rating);
                const valEl = document.getElementById('rater-preset-val');
                if (valEl) valEl.innerText = rating + ' / 5 Stars';
                done();
            }
        });

        // 3. Readonly 5 Stars Rating
        const rating3 = raterJs({
            element: document.querySelector("#rater-readonly"),
            starSize: 32,
            rating: 5,
            readOnly: true
        });
    }
});
