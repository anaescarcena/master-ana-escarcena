document.addEventListener('DOMContentLoaded', function () {
    var countDownDate = new Date('Oct 14, 2026 16:00:00').getTime();
    var countdownEl = document.getElementById('countdowncarlos');

    if (countdownEl) {
        setInterval(function () {
            var remaining = countDownDate - new Date().getTime();

            if (remaining < 0) {
                countdownEl.innerHTML = '¡Ha comenzado la formación!';
                return;
            }

            var days = Math.floor(remaining / 864e5);
            var hours = Math.floor((remaining % 864e5) / 36e5);
            var minutes = Math.floor((remaining % 36e5) / 6e4);
            var seconds = Math.floor((remaining % 6e4) / 1e3);

            countdownEl.innerHTML = 'Comenzamos en: <time>' + days + 'd ' + hours + 'h ' + minutes + 'm ' + seconds + 's </time>';
        }, 1000);
    }

    var mobileNav = document.getElementById('mobile-nab');
    var menuToggle = document.getElementById('menu-togle');
    var closeMenu = document.getElementById('close-menu');

    if (menuToggle && mobileNav) {
        menuToggle.addEventListener('click', function () {
            mobileNav.classList.add('expand-menu');
        });
    }

    if (closeMenu && mobileNav) {
        closeMenu.addEventListener('click', function () {
            mobileNav.classList.remove('expand-menu');
        });
    }

    var linkedinLink = document.getElementById('rrss-linkedin');
    if (linkedinLink) {
        linkedinLink.addEventListener('click', function () {
            if (typeof analyticsLinkedIn === 'function') {
                analyticsLinkedIn();
            }
        });
    }

    if (window.jQuery) {
        jQuery(window).scroll(function () {
            var header = jQuery('.navbar-header');
            jQuery(window).scrollTop() >= 30 ? header.addClass('fixed-navbar') : header.removeClass('fixed-navbar');
        });
    }
});
