/* Winter snow (owner 2026-12-01): the same code as algor.uz/resources/js/snow.js, as a plain deferred script
   (lingo has no bundler). Keep it in step with algor.uz and itfast.uz. Runs only in the season. */
(function () {
/**
 * Winter snow over every page (owner 2026-11-30: "hamma sahifada qor yog'sin"; 12-01: "yaxshiroq va yengilroq,
 * qotmasin"). The same file is used on algor.uz, itfast.uz and lingo.vexa.uz; keep the copies identical.
 *
 * Why it stays light:
 * - every flake is a pre-drawn sprite (a soft round dot): one drawImage per flake, no path, no colour string per frame;
 * - the canvas is drawn at CSS-pixel size (devicePixelRatio 1): soft dots need no retina, 4x fewer pixels on phones;
 * - 30 frames a second on phones and weak machines, 60 elsewhere; the loop stops while the tab is hidden;
 * - few flakes (fewer on narrow screens), and none at all for visitors who ask for reduced motion;
 * - a phone's address bar showing/hiding (a height-only shrink) never rebuilds the canvas.
 * Why it looks better: three depths (small slow far flakes, large brighter near ones), a gentle shared wind that
 * changes over time, and each flake sways on its own.
 */
function initSnow() {
    if (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches || document.getElementById('site-snow')) return;

    const canvas = document.createElement('canvas');
    canvas.id = 'site-snow';
    canvas.setAttribute('aria-hidden', 'true');
    canvas.style.cssText = 'position:fixed;left:0;top:0;width:100vw;height:100vh;pointer-events:none;z-index:60;contain:strict;';
    document.body.appendChild(canvas);
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const weak = window.innerWidth < 768 || (navigator.hardwareConcurrency || 8) <= 4 || navigator.connection?.saveData;
    const frameMs = weak ? 1000 / 30 : 1000 / 60;

    // A soft dot per depth, drawn once.
    const layers = [
        { r: 1.3, alpha: 0.45, fall: 22, sway: 8 },    // far
        { r: 2.1, alpha: 0.7, fall: 38, sway: 14 },    // middle
        { r: 3.2, alpha: 0.9, fall: 60, sway: 22 },    // near
    ].map((layer) => {
        const size = Math.ceil(layer.r * 4);
        const sprite = document.createElement('canvas');
        sprite.width = sprite.height = size;
        const g = sprite.getContext('2d');
        const grad = g.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
        grad.addColorStop(0, `rgba(255,255,255,${layer.alpha})`);
        grad.addColorStop(0.45, `rgba(235,245,255,${layer.alpha * 0.8})`);
        grad.addColorStop(1, 'rgba(220,238,255,0)');
        g.fillStyle = grad;
        g.fillRect(0, 0, size, size);
        return { ...layer, sprite, half: size / 2 };
    });

    let width = 0;
    let height = 0;
    const flakes = [];
    const want = () => (width < 640 ? 28 : width < 1200 ? 48 : 70);
    const make = (anywhere) => {
        const roll = Math.random();
        const layer = layers[roll < 0.5 ? 0 : roll < 0.85 ? 1 : 2];   // most flakes far away
        return {
            layer,
            x: Math.random() * width,
            y: anywhere ? Math.random() * height : -layer.half * 2 - Math.random() * 40,
            speed: layer.fall * (0.8 + Math.random() * 0.4),
            phase: Math.random() * Math.PI * 2,
            spin: 0.6 + Math.random() * 0.8,
        };
    };

    const resize = () => {
        const w = window.innerWidth;
        const h = window.innerHeight;
        if (w === width && h <= height) return;       // the address bar moved: nothing to rebuild
        width = w;
        height = h;
        canvas.width = width;
        canvas.height = height;
        const n = want();
        while (flakes.length < n) flakes.push(make(true));
        flakes.length = n;
    };

    let frame = 0;
    let last = 0;
    let time = 0;
    const tick = (now) => {
        frame = requestAnimationFrame(tick);
        const elapsed = now - last;
        if (elapsed < frameMs - 1) return;            // 30 fps on weak devices
        const dt = Math.min(elapsed, 100) / 1000;     // seconds; no jump after a pause
        last = now;
        time += dt;
        const wind = Math.sin(time * 0.13) * 12 + Math.sin(time * 0.31) * 6;   // px/s, slowly changing

        ctx.clearRect(0, 0, width, height);
        for (const f of flakes) {
            const { layer } = f;
            f.phase += f.spin * dt;
            f.y += f.speed * dt;
            f.x += (wind * (layer.r / 3) + Math.cos(f.phase) * layer.sway * 0.6) * dt;
            if (f.y > height + layer.half) Object.assign(f, make(false));
            else if (f.x < -10) f.x = width + 5;
            else if (f.x > width + 10) f.x = -5;
            ctx.drawImage(layer.sprite, (f.x - layer.half) | 0, (f.y - layer.half) | 0);
        }
    };

    const start = () => { if (!frame) { last = performance.now(); frame = requestAnimationFrame(tick); } };
    const stop = () => { cancelAnimationFrame(frame); frame = 0; };

    resize();
    let resizeTimer = 0;
    window.addEventListener('resize', () => { clearTimeout(resizeTimer); resizeTimer = setTimeout(resize, 150); }, { passive: true });
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    if (!document.hidden) start();
}

/** Winter: 30 November (the owner turned it on that evening) to the end of February. */
function isSnowSeason(date = new Date()) {
    const month = date.getMonth() + 1;
    return month === 12 || month === 1 || month === 2 || (month === 11 && date.getDate() === 30);
}

if (isSnowSeason()) initSnow();
})();
