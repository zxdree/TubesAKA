/**
 * Shared UI Chrome Controller:
 * - Collapsible bottom dock drawer
 * - Mobile offcanvas navigation drawer
 */
(function () {
    const footerShell = document.getElementById('rk-footer-shell');
    const footerHook = document.getElementById('rk-footer-hook');
    if (footerShell && footerHook) {
        footerHook.addEventListener('click', () => {
            const open = footerShell.dataset.open === 'true';
            footerShell.dataset.open = open ? 'false' : 'true';
            footerHook.setAttribute('aria-expanded', open ? 'false' : 'true');
        });
    }

    const drawer = document.getElementById('rk-mobile-drawer');
    const drawerOpenBtn = document.getElementById('rk-menu-open');
    const drawerCloseBtn = document.getElementById('rk-menu-close');
    function setDrawer(open) {
        if (!drawer) return;
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    }
    if (drawerOpenBtn) drawerOpenBtn.addEventListener('click', () => setDrawer(true));
    if (drawerCloseBtn) drawerCloseBtn.addEventListener('click', () => setDrawer(false));
})();
