/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   SWEETALERT2 SHOWCASE CONTROLLER
   Developed with premium UI/UX standards
   ui-extended-sweetalert2-demo.js — Triggers interactive modal alerts,
   confirmation dialogs, and auto-closing popups using SweetAlert2.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swal === 'undefined') return;

    // 1. Success Alert
    document.getElementById('btn-swal-success')?.addEventListener('click', function () {
        Swal.fire({
            title: 'Action Successful!',
            text: 'Your changes have been saved successfully.',
            icon: 'success',
            confirmButtonColor: '#072F1F',
            confirmButtonText: 'Great!'
        });
    });

    // 2. Warning Delete Alert
    document.getElementById('btn-swal-warning')?.addEventListener('click', function () {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this action!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#072F1F',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Deleted!',
                    text: 'Target item has been deleted.',
                    icon: 'success',
                    confirmButtonColor: '#072F1F'
                });
            }
        });
    });

    // 3. Auto Close Timer Alert
    document.getElementById('btn-swal-timer')?.addEventListener('click', function () {
        let timerInterval;
        Swal.fire({
            title: 'Auto Closing Alert!',
            html: 'Closing automatically in <b></b> milliseconds.',
            timer: 2000,
            timerProgressBar: true,
            didOpen: () => {
                Swal.showLoading();
                const timer = Swal.getHtmlContainer().querySelector('b');
                timerInterval = setInterval(() => {
                    timer.textContent = `${Swal.getTimerLeft()}`;
                }, 100);
            },
            willClose: () => {
                clearInterval(timerInterval);
            }
        });
    });

    // 4. Custom HTML Alert
    document.getElementById('btn-swal-html')?.addEventListener('click', function () {
        Swal.fire({
            title: '<strong>Spark Pro <u>Premium</u></strong>',
            icon: 'info',
            html: 'You can use <b>custom HTML</b> tags, ' +
                '<a href="https://sparkadmin.web.id" target="_blank">external links</a> ' +
                'and rich formatting inside SweetAlert modals.',
            showCloseButton: true,
            showCancelButton: true,
            focusConfirm: false,
            confirmButtonText: '<i class="bi bi-hand-thumbs-up-fill me-1"></i> Awesome!',
            confirmButtonColor: '#072F1F',
            cancelButtonText: '<i class="bi bi-x-lg me-1"></i> Cancel'
        });
    });
});
