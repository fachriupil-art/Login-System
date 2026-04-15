{{-- ===== PRINTPRO — ELEGANT MINIMAL SPLASH ===== --}}
<style>
#spl {
    position: fixed;
    inset: 0;
    z-index: 100000;
    background: #080b14;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Plus Jakarta Sans', sans-serif;
    overflow: hidden;
    transition: opacity 0.7s cubic-bezier(0.4,0,0.2,1), filter 0.7s ease;
}

/* Soft vignette */
#spl::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 90% 80% at 50% 50%,
        transparent 40%,
        rgba(0,0,0,0.7) 100%);
    pointer-events: none;
    z-index: 1;
}

/* Ambient light source */
.spl-light {
    position: absolute;
    width: 700px; height: 700px;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    background: radial-gradient(circle,
        rgba(99,102,241,0.14) 0%,
        rgba(34,211,238,0.07) 40%,
        transparent 70%);
    animation: lightBreath 4s ease-in-out infinite alternate;
    pointer-events: none;
}
@keyframes lightBreath {
    from { transform: translate(-50%,-50%) scale(0.9); opacity: 0.7; }
    to   { transform: translate(-50%,-50%) scale(1.1); opacity: 1; }
}

/* Particle canvas */
#splC { position: absolute; inset: 0; z-index: 2; }

/* ── Core ── */
.spl-core {
    position: relative;
    z-index: 10;
    display: flex;
    flex-direction: column;
    align-items: center;
    animation: coreIn 1s cubic-bezier(0.16,1,0.3,1) both;
}
@keyframes coreIn {
    from { opacity: 0; transform: scale(0.92) translateY(16px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}

/* ── Logo ring system ── */
.spl-ring-wrap {
    position: relative;
    width: 150px; height: 150px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 36px;
}

/* Single elegant SVG spinner */
.spl-svg {
    position: absolute;
    inset: 0;
    animation: spin 2s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.spl-svg-inner {
    position: absolute;
    inset: 18px;
    animation: spinR 3s linear infinite;
}
@keyframes spinR { to { transform: rotate(-360deg); } }

/* Logo glass square */
.spl-logo-sq {
    width: 84px; height: 84px;
    border-radius: 22px;
    background: linear-gradient(145deg, rgba(255,255,255,0.07), rgba(255,255,255,0.02));
    border: 1px solid rgba(255,255,255,0.1);
    box-shadow:
        0 0 0 1px rgba(99,102,241,0.15),
        0 20px 60px rgba(0,0,0,0.5),
        0 0 40px rgba(99,102,241,0.2),
        inset 0 1px 0 rgba(255,255,255,0.12);
    display: flex; align-items: center; justify-content: center;
    animation: sqFloat 3s ease-in-out infinite alternate;
    backdrop-filter: blur(20px);
}
@keyframes sqFloat {
    from { box-shadow: 0 0 0 1px rgba(99,102,241,0.15), 0 20px 40px rgba(0,0,0,0.5), 0 0 30px rgba(99,102,241,0.15), inset 0 1px 0 rgba(255,255,255,0.1); }
    to   { box-shadow: 0 0 0 1px rgba(99,102,241,0.3),  0 20px 60px rgba(0,0,0,0.5), 0 0 55px rgba(99,102,241,0.35), inset 0 1px 0 rgba(255,255,255,0.15); }
}

.spl-logo-sq img {
    width: 50px; height: 50px;
    object-fit: contain; border-radius: 12px;
}

/* ── Typography ── */
.spl-title {
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -1px;
    color: #fff;
    line-height: 1;
    margin-bottom: 6px;
    animation: txtIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.2s both;
}
@keyframes txtIn {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}

.spl-title b {
    background: linear-gradient(120deg, #a5b4fc, #67e8f9);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.spl-sub {
    font-size: 11px;
    font-weight: 600;
    color: #3d4f68;
    letter-spacing: 3.5px;
    text-transform: uppercase;
    margin-bottom: 32px;
    animation: txtIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.35s both;
}

/* ── Thin progress track ── */
.spl-track {
    width: 160px;
    height: 1.5px;
    background: rgba(255,255,255,0.05);
    border-radius: 99px;
    overflow: hidden;
    animation: txtIn 0.6s ease 0.5s both;
}
.spl-fill {
    height: 100%;
    width: 0;
    border-radius: 99px;
    background: linear-gradient(90deg, #6366f1, #22d3ee);
    box-shadow: 0 0 10px rgba(99,102,241,0.9);
    animation: fillAnim 2s cubic-bezier(0.4,0,0.2,1) 0.3s forwards;
}
@keyframes fillAnim {
    0%   { width: 0%; }
    50%  { width: 65%; }
    80%  { width: 88%; }
    100% { width: 100%; }
}

/* ── Status ── */
.spl-status {
    display: flex; align-items: center; gap: 6px;
    margin-top: 14px;
    animation: txtIn 0.6s ease 0.6s both;
}
.spl-dot {
    width: 4px; height: 4px;
    background: #6366f1;
    border-radius: 50%;
    animation: dotping 1.2s ease-in-out infinite alternate;
}
@keyframes dotping {
    from { opacity: 0.3; transform: scale(1); }
    to   { opacity: 1;   transform: scale(1.5); box-shadow: 0 0 6px rgba(99,102,241,0.8); }
}
.spl-stxt {
    font-size: 9.5px;
    font-weight: 700;
    color: #2d3a4e;
    letter-spacing: 3px;
    text-transform: uppercase;
    transition: opacity 0.35s ease;
}

/* ── Decorative lines ── */
.spl-line {
    position: absolute;
    opacity: 0.12;
    pointer-events: none;
}
.spl-line-h {
    width: 100%; height: 1px;
    background: linear-gradient(90deg, transparent, #6366f1 30%, #22d3ee 70%, transparent);
    top: 50%;
}
.spl-line-v {
    height: 100%; width: 1px;
    background: linear-gradient(180deg, transparent, #6366f1 30%, #22d3ee 70%, transparent);
    left: 50%;
}

/* ── Exit ── */
#spl.out {
    opacity: 0;
    filter: blur(8px) brightness(1.5);
    pointer-events: none;
}
</style>

<div id="spl">
    <div class="spl-light"></div>
    <div class="spl-line spl-line-h"></div>
    <div class="spl-line spl-line-v"></div>
    <canvas id="splC"></canvas>

    <div class="spl-core">
        <div class="spl-ring-wrap">
            <!-- Outer spinner ring SVG -->
            <svg class="spl-svg" viewBox="0 0 150 150" fill="none">
                <circle cx="75" cy="75" r="71" stroke="url(#rg1)" stroke-width="1.5"
                    stroke-linecap="round" stroke-dasharray="80 368"
                    opacity="0.8"/>
                <defs>
                    <linearGradient id="rg1" x1="0" y1="0" x2="150" y2="150">
                        <stop offset="0%" stop-color="#6366f1"/>
                        <stop offset="100%" stop-color="#22d3ee" stop-opacity="0"/>
                    </linearGradient>
                </defs>
            </svg>
            <!-- Inner counter-rotating ring -->
            <svg class="spl-svg-inner" viewBox="0 0 114 114" fill="none">
                <circle cx="57" cy="57" r="53" stroke="#7c3aed"
                    stroke-width="1" stroke-dasharray="30 304"
                    stroke-linecap="round" opacity="0.4"/>
            </svg>
            <!-- Logo -->
            <div class="spl-logo-sq">
                <img src="{{ asset('assets/img/logo-pro.png') }}" alt="{{ $shop_settings['shop_name'] ?? 'PrintPro' }}">
            </div>
        </div>

        <h1 class="spl-title">{{ $shop_settings['shop_name'] ?? 'PrintPro' }}</h1>
        <p class="spl-sub">Service Platform</p>

        <div class="spl-track">
            <div class="spl-fill"></div>
        </div>
        <div class="spl-status">
            <div class="spl-dot"></div>
            <span class="spl-stxt" id="splTxt">Memuat</span>
        </div>
    </div>
</div>

<script>
(function(){
    const loader = document.getElementById('spl');
    const txt    = document.getElementById('splTxt');
    const canvas = document.getElementById('splC');
    const ctx    = canvas.getContext('2d');

    /* ── Canvas resize ── */
    const resize = () => { canvas.width = innerWidth; canvas.height = innerHeight; };
    resize(); addEventListener('resize', resize);

    /* ── Minimal floating orbs ── */
    const orbs = Array.from({length: 30}, () => ({
        x: Math.random() * innerWidth,
        y: Math.random() * innerHeight,
        r: Math.random() * 1.5 + 0.3,
        vx: (Math.random() - 0.5) * 0.25,
        vy: (Math.random() - 0.5) * 0.25,
        a: Math.random() * 0.5 + 0.1,
    }));

    (function frame(){
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        orbs.forEach(o => {
            o.x += o.vx; o.y += o.vy;
            if(o.x < 0 || o.x > canvas.width)  o.vx *= -1;
            if(o.y < 0 || o.y > canvas.height) o.vy *= -1;
            ctx.beginPath();
            ctx.arc(o.x, o.y, o.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(99,102,241,${o.a})`;
            ctx.fill();
        });
        requestAnimationFrame(frame);
    })();

    /* ── Status ── */
    const msgs = ['Memuat', 'Menyiapkan', 'Selamat Datang'];
    let i = 0;
    const cycle = setInterval(() => {
        if(++i >= msgs.length) { clearInterval(cycle); }
        txt.style.opacity = '0';
        setTimeout(() => { txt.textContent = msgs[i] || msgs[msgs.length-1]; txt.style.opacity = '1'; }, 350);
    }, 650);

    /* ── Dismiss ── */
    const START = Date.now();
    const MIN   = 1800;

    const dismiss = () => {
        clearInterval(cycle);
        txt.textContent = 'Selamat Datang';
        txt.style.opacity = '1';
        const wait = Math.max(0, MIN - (Date.now() - START));
        setTimeout(() => {
            loader.classList.add('out');
            setTimeout(() => { loader.style.display = 'none'; document.body.style.overflow = 'auto'; }, 700);
        }, wait);
    };

    if(document.readyState === 'complete') dismiss();
    else addEventListener('load', dismiss);
})();
</script>