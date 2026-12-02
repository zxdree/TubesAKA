/**
 * Shared UI Chrome Controller:
 * - Light / Dark theme toggle with localStorage & View Transitions support
 * - Subtle Web Audio tactile feedback toggle
 * - Collapsible bottom dock drawer & Scroll-to-Top button
 * - Mobile offcanvas navigation drawer
 * - Right-side 3D stage Reset & Replay actions
 */
(function () {
    const root = document.documentElement;
    const THEME_KEY = 'rk-theme';
    const SOUND_KEY = 'rk-sound';

    let audioCtx = null;
    let soundEnabled = localStorage.getItem(SOUND_KEY) !== 'off';

    function playTone(freq = 520, duration = 0.055, type = 'sine', gainVal = 0.035) {
        if (!soundEnabled) return;
        try {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            if (!audioCtx) audioCtx = new Ctx();
            if (audioCtx.state === 'suspended') audioCtx.resume();

            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = type;
            osc.frequency.setValueAtTime(freq, audioCtx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(freq * 1.25, audioCtx.currentTime + duration);

            gain.gain.setValueAtTime(gainVal, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + duration);

            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start();
            osc.stop(audioCtx.currentTime + duration);
        } catch (_) {}
    }

    window.rkPlayTone = playTone;

    const themeBtn = document.getElementById('rk-theme-toggle');
    function applyTheme(next) {
        root.dataset.stTheme = next;
        try {
            localStorage.setItem(THEME_KEY, next);
        } catch (_) {}
        if (window.QuickSortStage?.setTheme) {
            window.QuickSortStage.setTheme(next);
        }
        window.dispatchEvent(new CustomEvent('rk:themechange', { detail: { theme: next } }));
    }

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const next = root.dataset.stTheme === 'dark' ? 'light' : 'dark';
            playTone(next === 'dark' ? 380 : 620, 0.07, 'triangle', 0.04);
            if (document.startViewTransition && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                document.startViewTransition(() => applyTheme(next));
            } else {
                applyTheme(next);
            }
        });
    }

    const soundBtn = document.getElementById('rk-sound-toggle');
    function syncSoundBtn() {
        if (!soundBtn) return;
        soundBtn.dataset.soundState = soundEnabled ? 'on' : 'off';
        soundBtn.setAttribute('aria-pressed', soundEnabled ? 'true' : 'false');
    }
    syncSoundBtn();

    if (soundBtn) {
        soundBtn.addEventListener('click', () => {
            soundEnabled = !soundEnabled;
            try {
                localStorage.setItem(SOUND_KEY, soundEnabled ? 'on' : 'off');
            } catch (_) {}
            syncSoundBtn();
            if (soundEnabled) playTone(580, 0.06, 'sine', 0.04);
        });
    }

    const footerShell = document.getElementById('rk-footer-shell');
    const footerHook = document.getElementById('rk-footer-hook');
    if (footerShell && footerHook) {
        footerHook.addEventListener('click', () => {
            const open = footerShell.dataset.open === 'true';
            footerShell.dataset.open = open ? 'false' : 'true';
            footerHook.setAttribute('aria-expanded', open ? 'false' : 'true');
            playTone(open ? 340 : 480, 0.05, 'sine', 0.03);
        });
    }

    const scrollTopBtn = document.getElementById('rk-scroll-top');
    if (scrollTopBtn) {
        const updateScrollBtn = () => {
            const show = window.scrollY > 240;
            scrollTopBtn.style.opacity = show ? '1' : '0';
            scrollTopBtn.style.pointerEvents = show ? 'auto' : 'none';
        };
        window.addEventListener('scroll', updateScrollBtn, { passive: true });
        updateScrollBtn();
        scrollTopBtn.addEventListener('click', () => {
            playTone(660, 0.06, 'sine', 0.03);
            window.scrollTo({ top: 0, behavior: 'smooth' });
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

    // Right-side 3D stage controls
    const resetCamBtn = document.getElementById('rk-stage-reset');
    if (resetCamBtn) {
        resetCamBtn.addEventListener('click', () => {
            window.QuickSortStage?.resetCamera();
            playTone(460, 0.05, 'sine', 0.03);
        });
    }

    const pulseStageBtn = document.getElementById('rk-stage-pulse');
    if (pulseStageBtn) {
        pulseStageBtn.addEventListener('click', () => {
            const algo = document.getElementById('algo')?.value || 'both';
            const scenario = document.getElementById('scenario')?.value || 'random';
            const order = document.getElementById('order')?.value || 'desc';
            window.QuickSortStage?.playSortPulse(algo, scenario, order);
            playTone(580, 0.06, 'triangle', 0.035);
        });
    }
})();
