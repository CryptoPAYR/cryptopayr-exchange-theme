/**
 * CryptoPayr Exchange theme — light/dark toggle + mobile menu.
 * The initial dark/light class is set inline in <head> to avoid a flash;
 * this only wires up the controls.
 */
(function () {
    'use strict';

    var root = document.documentElement;
    var cfg = window.CPXT || {};

    /* ---- Light / dark toggle ---- */
    var toggle = document.querySelector('.cpx-theme-toggle');
    if (toggle && cfg.allowToggle) {
        toggle.addEventListener('click', function () {
            var dark = !root.classList.contains('cpx-dark');
            root.classList.toggle('cpx-dark', dark);
            try { localStorage.setItem('cpxt-mode', dark ? 'dark' : 'light'); } catch (e) {}
            toggle.setAttribute('aria-pressed', dark ? 'true' : 'false');
        });
    }

    /* ---- Remove the "Loading…" placeholder once the widget iframe mounts ----
       The swap SDK appends its <iframe> beside our placeholder without clearing
       the container, so drop the placeholder as soon as an iframe appears. */
    function clearPlaceholder(mount) {
        var ph = mount.querySelector('.cpx-widget-fallback');
        if (ph && mount.querySelector('iframe')) { ph.parentNode.removeChild(ph); return true; }
        return false;
    }
    Array.prototype.forEach.call(document.querySelectorAll('.cryptopayr-exchange'), function (mount) {
        if (clearPlaceholder(mount)) return;
        if (typeof MutationObserver !== 'function') return;
        var obs = new MutationObserver(function () {
            if (clearPlaceholder(mount)) obs.disconnect();
        });
        obs.observe(mount, { childList: true });
    });

    /* ---- Mobile menu ---- */
    var burger = document.querySelector('.cpx-burger');
    var menu = document.querySelector('.cpx-mobile-nav');
    if (burger && menu) {
        burger.addEventListener('click', function () {
            var open = menu.classList.toggle('open');
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        menu.addEventListener('click', function (e) {
            if (e.target.tagName === 'A') {
                menu.classList.remove('open');
                burger.setAttribute('aria-expanded', 'false');
            }
        });
    }
})();
