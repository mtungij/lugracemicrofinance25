/* Modern theme: light/dark toggle + PWA install button.
   The theme attribute itself is applied in <head> (see incs/header.php)
   so the page never flashes the wrong colours. */
(function () {
    var KEY = 'evamo-theme';
    var root = document.documentElement;

    function current() {
        return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function syncIcon() {
        var btn = document.getElementById('themeToggle');
        if (!btn) return;
        var dark = current() === 'dark';
        btn.title = dark ? 'Light mode' : 'Dark mode';
    }

    function setTheme(theme) {
        if (theme === 'dark') root.setAttribute('data-theme', 'dark');
        else root.removeAttribute('data-theme');
        try { localStorage.setItem(KEY, theme); } catch (e) {}
        syncIcon();
    }

    // PWA install prompt
    var deferredPrompt = null;
    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;
    });

    document.addEventListener('DOMContentLoaded', function () {
        syncIcon();

        var toggle = document.getElementById('themeToggle');
        if (toggle) {
            toggle.addEventListener('click', function () {
                setTheme(current() === 'dark' ? 'light' : 'dark');
            });
        }

        setupInstall();
        setupCrumbToggle();
        setupAutoCustomerSearch();
    });

    // ---- Customer search forms: open the customer as soon as one is picked (no Search button) ----
    // Applies to any form whose only field is a customer_id select (teller dashboard, deposit,
    // loan application, statements...). Forms with more fields keep their button.
    function setupAutoCustomerSearch() {
        var $ = window.jQuery;
        if (!$) { return; }
        $('form').each(function () {
            var form = this, $f = $(form);
            var $sel = $f.find('select[name="customer_id"]');
            if ($sel.length !== 1) { return; }
            var others = $f.find('input, select, textarea').filter(function () {
                return this !== $sel[0] && this.type !== 'hidden' && this.type !== 'submit' && this.type !== 'button'
                    && !$(this).hasClass('select2-search__field');
            });
            if (others.length) { return; }
            $f.find('button[type="submit"], input[type="submit"]').hide();
            $sel.on('change', function () {
                if (!this.value || form.dataset.autoSent) { return; }
                form.dataset.autoSent = '1';
                $f.trigger('submit'); // runs page handlers (loader), then submits
            });
        });
    }

    // ---- Phones: the sidebar button sits next to the breadcrumb, not alone in the top bar ----
    // (CSS shows .crumb-toggle and hides the top-bar button only below 768px.)
    function setupCrumbToggle() {
        var main = document.querySelector('#main-content > .container-fluid');
        var topBtn = document.querySelector('.navbar-fixed-top .btn-toggle-offcanvas');
        if (!main || !topBtn) return;
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'crumb-toggle';
        btn.setAttribute('aria-label', 'Menu');
        btn.innerHTML = topBtn.innerHTML;
        btn.addEventListener('click', function (e) {
            e.stopPropagation(); // a click inside #main-content closes the sidebar
            document.body.classList.toggle('offcanvas-active');
        });
        var row = document.createElement('div');
        row.className = 'crumb-row';
        var crumb = main.querySelector('.block-header .breadcrumb');
        if (crumb) {
            crumb.parentNode.insertBefore(row, crumb);
            row.appendChild(btn);
            row.appendChild(crumb);
        } else {
            row.appendChild(btn);
            main.insertBefore(row, main.firstChild);
        }
        document.body.classList.add('has-crumb-toggle');
    }

    // ---- Install "Mikoposoft" as an app (PWA) ----
    function isInstalled() {
        return (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) || window.navigator.standalone === true;
    }
    function isIOS() {
        return /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    }
    var TXT = {
        title: 'Sakinisha Mikoposoft',
        ios: 'Kwenye iPhone/iPad (Safari): bonyeza kitufe cha <b>Share</b> <span style="font-size:18px">&#x2B06;&#xFE0E;</span> chini, kisha chagua <b>Add to Home Screen</b>.',
        other: 'Fungua menyu ya browser (<b>&#8942;</b> juu kulia) kisha chagua <b>Install app</b> au <b>Add to Home screen</b>.',
        why: 'Kama chaguo halionekani, hakikisha unatumia Chrome au Edge na tovuti iko kwenye <b>https</b>.',
        ok: 'Sawa'
    };
    function showInstallHelp() {
        var old = document.getElementById('pwaHelp');
        if (old) { old.remove(); }
        var wrap = document.createElement('div');
        wrap.id = 'pwaHelp';
        wrap.setAttribute('role', 'dialog');
        wrap.style.cssText = 'position:fixed;inset:0;z-index:99999;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;padding:16px';
        var dark = document.documentElement.getAttribute('data-theme') === 'dark';
        wrap.innerHTML = '<div style="background:' + (dark ? '#0f172a' : '#fff') + ';color:' + (dark ? '#e2e8f0' : '#0f172a') + ';border-radius:16px;max-width:380px;width:100%;padding:24px;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,.3)">'
            + '<img src="' + (window.EVAMO_SW_URL || '').replace(/sw\.js$/, '') + 'assets/img/pwa/icon-192.png" width="72" height="72" style="border-radius:16px;border:1px solid #e5e7eb" alt="">'
            + '<h5 style="font-weight:800;margin:14px 0 8px">' + TXT.title + '</h5>'
            + '<p style="margin:0 0 10px;line-height:1.5">' + (isIOS() ? TXT.ios : TXT.other) + '</p>'
            + (isIOS() ? '' : '<p style="margin:0 0 16px;font-size:.85rem;opacity:.75">' + TXT.why + '</p>')
            + '<button type="button" id="pwaHelpOk" style="background:#0891b2;color:#fff;border:0;border-radius:8px;padding:9px 28px;font-weight:600">' + TXT.ok + '</button></div>';
        document.body.appendChild(wrap);
        var close = function () { wrap.remove(); };
        wrap.addEventListener('click', function (e) { if (e.target === wrap) { close(); } });
        document.getElementById('pwaHelpOk').addEventListener('click', close);
    }
    function setupInstall() {
        var install = document.getElementById('installApp');
        if (!install) { return; }
        install.title = TXT.title;
        if (isInstalled()) { install.style.display = 'none'; return; }
        install.addEventListener('click', function () {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then(function (r) {
                    deferredPrompt = null;
                    if (r && r.outcome === 'accepted') { install.style.display = 'none'; }
                });
            } else {
                showInstallHelp();
            }
        });
        window.addEventListener('appinstalled', function () { install.style.display = 'none'; deferredPrompt = null; });
    }

    if ('serviceWorker' in navigator && window.EVAMO_SW_URL) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register(window.EVAMO_SW_URL).catch(function () {});
        });
    }
})();
