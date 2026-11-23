/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   COMING SOON PAGE COUNTDOWN CONTROLLER
   Developed with premium UI/UX standards
   page-coming-soon.js — Drives the real-time countdown timer on the Coming
   Soon page, updating days, hours, minutes, and seconds every second.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {
    const daysElem = document.getElementById('countdown-days');
    const hoursElem = document.getElementById('countdown-hours');
    const minutesElem = document.getElementById('countdown-minutes');
    const secondsElem = document.getElementById('countdown-seconds');

    if (!daysElem || !hoursElem || !minutesElem || !secondsElem) return;

    // Set launch target date: 14 days 8 hours from now
    const launchDate = new Date();
    launchDate.setDate(launchDate.getDate() + 14);
    launchDate.setHours(launchDate.getHours() + 8);

    function updateTimer() {
        const now = new Date().getTime();
        const distance = launchDate.getTime() - now;

        if (distance <= 0) {
            daysElem.textContent = '00';
            hoursElem.textContent = '00';
            minutesElem.textContent = '00';
            secondsElem.textContent = '00';
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        daysElem.textContent = days < 10 ? '0' + days : days;
        hoursElem.textContent = hours < 10 ? '0' + hours : hours;
        minutesElem.textContent = minutes < 10 ? '0' + minutes : minutes;
        secondsElem.textContent = seconds < 10 ? '0' + seconds : seconds;
    }

    // Run immediately on page load and update every 1 second
    updateTimer();
    setInterval(updateTimer, 1000);
});
