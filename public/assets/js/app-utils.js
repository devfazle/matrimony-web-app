/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   GLOBAL UTILITIES & HELPER SCRIPTS
   Developed with premium UI/UX standards
   app-utils.js — Provides reusable utility functions used across all pages:
   code copy-to-clipboard, icon click-to-copy, lucide icon rendering, and
   sidebar/navbar interaction handlers.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

/**
 * Copies code snippet content to clipboard and updates UI status.
 * Reusable utility across demo & UI documentation pages.
 * @param {HTMLElement} btn - The trigger button element.
 */
function copyCode(btn) {
    if (!btn) return;
    var codeText = '';
    if (btn.nextElementSibling) {
        codeText = btn.nextElementSibling.innerText;
    } else {
        var parent = btn.parentElement;
        var codeEl = parent ? parent.querySelector('code, pre') : null;
        if (codeEl) codeText = codeEl.innerText;
    }
    
    if (!codeText) return;
    
    navigator.clipboard.writeText(codeText).then(function() {
        var originalText = btn.innerText;
        btn.innerText = 'Copied!';
        btn.classList.add('copied');
        setTimeout(function() {
            btn.innerText = originalText;
            btn.classList.remove('copied');
        }, 1500);
    }).catch(function(err) {
        console.error('Failed to copy code snippet: ', err);
    });
}

/**
 * Initializes click-to-copy handler for icon gallery demo pages.
 */
function initIconCopy() {
    var iconCards = document.querySelectorAll('.icon-demo-card');
    if (!iconCards.length) return;
    
    iconCards.forEach(function(card) {
        card.addEventListener('click', function() {
            var nameEl = card.querySelector('.icon-demo-name');
            if (!nameEl) return;
            var iconName = nameEl.innerText.trim();
            var codeToCopy = iconName;
            
            // Format as Lucide HTML tag if Lucide icon gallery card
            if (card.querySelector('[data-lucide]') || card.closest('.lucide-gallery')) {
                codeToCopy = '<i data-lucide="' + iconName + '"></i>';
            }
            
            navigator.clipboard.writeText(codeToCopy).then(function() {
                var toastMsg = document.getElementById('toast-message');
                var toastEl = document.getElementById('copy-toast');
                if (toastMsg) toastMsg.innerText = 'Copied "' + codeToCopy + '" to clipboard!';
                if (toastEl) {
                    toastEl.classList.remove('d-none');
                    toastEl.classList.add('d-flex');
                    setTimeout(function() {
                        toastEl.classList.remove('d-flex');
                        toastEl.classList.add('d-none');
                    }, 2500);
                }
            }).catch(function(err) {
                console.error('Failed to copy icon snippet: ', err);
            });
        });
    });
}

/**
 * Initializes Bootstrap Tooltips and Popovers globally.
 */
function initTooltipsAndPopovers() {
    if (typeof bootstrap === 'undefined') return;
    
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function(el) {
        new bootstrap.Tooltip(el);
    });
    
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.forEach(function(el) {
        new bootstrap.Popover(el);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    initIconCopy();
    initTooltipsAndPopovers();
});
