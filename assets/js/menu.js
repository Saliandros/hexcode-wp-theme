// Et native dialog-panel giver fokusstyring og Escape-lukning uden et ekstra bibliotek.
document.querySelectorAll('.site-navigation').forEach(function (navigation) {
    const button = navigation.querySelector('.menu-knap');
    const menu = navigation.querySelector('.primary-menu');
    const panel = navigation.querySelector('.mobilmenu');
    if (!button || !menu || !panel || typeof panel.showModal !== 'function') {
        return;
    }

    const closeButton = panel.querySelector('.menu-luk');
    const slot = panel.querySelector('.mobilmenu-links');
    if (!closeButton || !slot) {
        return;
    }
    navigation.classList.add('menu-klar');
    navigation.closest('.site-header')?.classList.add('menu-klar');
    // Samme panel bruges på tablet, hvis det er valgt i Customizer.
    const breakpoint = navigation.dataset.tabletBurger === 'true' ? '48rem' : '30rem';
    const mobile = window.matchMedia('(max-width: ' + breakpoint + ')');
    // Markøren bevarer menuens oprindelige placering på desktop og tablet.
    const placeholder = document.createComment('Hovedmenuens placering');
    menu.before(placeholder);

    let closing = false;
    let closeTimer;

    function finishClose() {
        clearTimeout(closeTimer);
        closing = false;
        panel.classList.remove('lukker');
        if (panel.open) {
            panel.close();
        }
        button.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('mobilmenu-aaben');
    }

    function closeMenu() {
        if (!panel.open || closing) {
            return;
        }
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            finishClose();
            return;
        }
        // Behold dialogen og fokuslåsen, indtil ud-animationen er færdig.
        closing = true;
        panel.classList.add('lukker');
        closeTimer = setTimeout(finishClose, 350);
    }

    panel.addEventListener('animationend', function (event) {
        if (event.target === panel && event.animationName === 'menu-ud' && closing) {
            finishClose();
        }
    });

    function updateLayout() {
        const focusInMenu = menu.contains(document.activeElement);
        const focusInPanel = panel.contains(document.activeElement);
        const focusOnButton = document.activeElement === button;
        finishClose();
        button.hidden = !mobile.matches;
        if (mobile.matches) {
            slot.append(menu);
            if (focusInMenu || focusInPanel) {
                button.focus();
            }
        } else {
            placeholder.after(menu);
            if (focusOnButton || focusInPanel) {
                menu.querySelector('a')?.focus();
            }
        }
    }

    button.addEventListener('click', function () {
        if (!mobile.matches) {
            return;
        }
        panel.showModal();
        button.setAttribute('aria-expanded', 'true');
        document.body.classList.add('mobilmenu-aaben');
    });

    closeButton.addEventListener('click', closeMenu);
    panel.addEventListener('close', function () {
        // En gammel close-hændelse må ikke nulstille en netop genåbnet menu.
        if (!panel.open) {
            finishClose();
        }
    });
    // Udsæt browserens Escape-lukning, så ud-animationen kan nå at spille.
    panel.addEventListener('cancel', function (event) {
        event.preventDefault();
        closeMenu();
    });
    // Klik på baggrunden lukker også panelet.
    panel.addEventListener('click', function (event) {
        const rect = panel.getBoundingClientRect();
        if (event.target === panel && (event.clientX < rect.left || event.clientX > rect.right ||
            event.clientY < rect.top || event.clientY > rect.bottom)) {
            closeMenu();
        }
    });
    menu.addEventListener('click', function (event) {
        if (mobile.matches && event.target.closest('a')) {
            closeMenu();
        }
    });

    mobile.addEventListener('change', updateLayout);
    updateLayout();
});
