<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('page-title', 'Park Map')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            color: #1a4731;
            position: relative;
            overflow-x: hidden;
        }

        /* ── Animated background — yellow-green ── */
        .bg-animated {
            position: fixed;
            inset: 0;
            background: linear-gradient(160deg, #c8d84a 0%, #b5cc2e 40%, #a8c21e 100%);
            z-index: -2;
        }

        /* Floating leaf canvas */
        #leaf-canvas {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
        }

        /* Glow blobs — yellow-green tones */
        .bg-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.35;
            z-index: -1;
            pointer-events: none;
            animation: blobFloat 12s ease-in-out infinite alternate;
        }
        .bg-blob.b1 { width: 420px; height: 420px; background: #d4e157; top: -100px; left: -80px;  animation-delay: 0s; }
        .bg-blob.b2 { width: 320px; height: 320px; background: #9ccc30; top: 40%;   right: -70px; animation-delay: 3s; }
        .bg-blob.b3 { width: 360px; height: 360px; background: #c6d931; bottom: -60px; left: 30%; animation-delay: 6s; }

        @keyframes blobFloat {
            0%   { transform: translateY(0px)  scale(1);    }
            100% { transform: translateY(32px) scale(1.08); }
        }

        /* ── Fixed sticky header ── */
        .public-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: linear-gradient(135deg, #2d6a4f 0%, #1a4731 100%);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 16px rgba(0,0,0,0.22);
        }

        .public-header .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
        }

        .public-header .brand .icon {
            font-size: 24px;
            animation: sway 3s ease-in-out infinite;
            display: inline-block;
        }

        @keyframes sway {
            0%, 100% { transform: rotate(-5deg); }
            50%       { transform: rotate(5deg);  }
        }

        .public-header .tagline {
            font-size: 12px;
            color: rgba(255,255,255,0.6);
        }

        /* Push content down so it doesn't hide behind fixed header */
        .header-spacer {
            height: 64px; /* matches header height */
        }

        /* ── Main content ── */
        .public-content {
            padding: 24px 16px 40px;
            max-width: 860px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* ── Footer ── */
        .public-footer {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, #1a4731 0%, #2d6a4f 100%);
            color: #fff;
            margin-top: 20px;
        }

        .footer-inner {
            max-width: 860px;
            margin: 0 auto;
            padding: 32px 24px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        .footer-brand span { font-size: 26px; }

        .footer-tagline {
            font-size: 13px;
            color: rgba(255,255,255,0.55);
            text-align: center;
            max-width: 420px;
            line-height: 1.6;
        }

        .footer-divider {
            width: 60px;
            height: 2px;
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
        }

        .footer-contact-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.5);
            margin-bottom: 12px;
            text-align: center;
        }

        .footer-contact-cards {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .contact-card {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 12px;
            padding: 12px 18px;
            transition: background 0.2s;
            text-decoration: none;
        }

        .contact-card:hover { background: rgba(255,255,255,0.16); }

        .contact-card .card-icon {
            font-size: 20px;
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-card .card-info .card-label {
            font-size: 10px;
            color: rgba(255,255,255,0.45);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .contact-card .card-info .card-value {
            font-size: 13px;
            color: #fff;
            font-weight: 500;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding: 14px 24px;
            text-align: center;
            font-size: 11px;
            color: rgba(255,255,255,0.35);
        }

        @media (max-width: 480px) {
            .contact-card { width: 100%; }
            .footer-contact-cards { flex-direction: column; align-items: stretch; }
            .header-spacer { height: 70px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Animated background -->
    <div class="bg-animated"></div>
    <div class="bg-blob b1"></div>
    <div class="bg-blob b2"></div>
    <div class="bg-blob b3"></div>
    <canvas id="leaf-canvas"></canvas>

    <!-- Fixed header -->
    <header class="public-header">
        <a href="/map" class="brand">
            <span class="icon">🌳</span>
            <div>
                <div>Park CR Finder</div>
                <div class="tagline">Find the nearest available comfort room</div>
            </div>
        </a>
    </header>

    <!-- Spacer so content doesn't hide under fixed header -->
    <div class="header-spacer"></div>

    <!-- Main content -->
    <main class="public-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="public-footer">
        <div class="footer-inner">

            <div class="footer-brand">
                <span>🏛️</span>
                Park Management Authorities
            </div>

            <p class="footer-tagline">
                For any concerns, issues, or feedback regarding the park's comfort room system, please don't hesitate to reach out to us.
            </p>

            <div class="footer-divider"></div>

            <div>
                <div class="footer-contact-title">📬 Contact Us</div>
                <div class="footer-contact-cards">

                    <a href="mailto:parkmanagement@email.com" class="contact-card">
                        <div class="card-icon">✉️</div>
                        <div class="card-info">
                            <div class="card-label">Email</div>
                            <div class="card-value">parkmanagement@email.com</div>
                        </div>
                    </a>

                    <a href="tel:+639123456789" class="contact-card">
                        <div class="card-icon">📞</div>
                        <div class="card-info">
                            <div class="card-label">Phone</div>
                            <div class="card-value">+63 912 345 6789</div>
                        </div>
                    </a>

                </div>
            </div>

        </div>

        <div class="footer-bottom">
            &copy; {{ date('Y') }} Park Management Authorities. All rights reserved.
        </div>
    </footer>

    <!-- Floating leaves animation -->
    <script>
    (function () {
        const canvas = document.getElementById('leaf-canvas');
        const ctx    = canvas.getContext('2d');

        function resize() {
            canvas.width  = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        // Yellow-green leaf tones to match background
        const LEAF_COLORS = [
            'rgba(180,200,30,0.22)',
            'rgba(150,180,20,0.18)',
            'rgba(200,220,50,0.20)',
            'rgba(140,170,15,0.16)',
            'rgba(100,140,10,0.14)',
            'rgba(220,230,80,0.18)',
        ];

        function randomBetween(a, b) { return a + Math.random() * (b - a); }

        class Leaf {
            constructor() { this.reset(true); }

            reset(initial = false) {
                this.x          = randomBetween(0, canvas.width);
                this.y          = initial ? randomBetween(-200, canvas.height) : -30;
                this.size       = randomBetween(10, 22);
                this.speedY     = randomBetween(0.4, 1.0);
                this.speedX     = randomBetween(-0.4, 0.4);
                this.angle      = randomBetween(0, Math.PI * 2);
                this.spin       = randomBetween(-0.02, 0.02);
                this.color      = LEAF_COLORS[Math.floor(Math.random() * LEAF_COLORS.length)];
                this.sway       = randomBetween(0.3, 0.8);
                this.swayOffset = randomBetween(0, Math.PI * 2);
                this.tick       = 0;
            }

            update() {
                this.tick   += 0.02;
                this.x      += this.speedX + Math.sin(this.tick * this.sway + this.swayOffset) * 0.5;
                this.y      += this.speedY;
                this.angle  += this.spin;
                if (this.y > canvas.height + 40) this.reset();
            }

            draw() {
                ctx.save();
                ctx.translate(this.x, this.y);
                ctx.rotate(this.angle);
                ctx.fillStyle = this.color;
                ctx.beginPath();
                ctx.moveTo(0, -this.size);
                ctx.bezierCurveTo( this.size * 0.8, -this.size * 0.5,  this.size * 0.8, this.size * 0.5, 0, this.size);
                ctx.bezierCurveTo(-this.size * 0.8,  this.size * 0.5, -this.size * 0.8, -this.size * 0.5, 0, -this.size);
                ctx.fill();
                ctx.strokeStyle = 'rgba(100,130,10,0.18)';
                ctx.lineWidth   = 0.8;
                ctx.beginPath();
                ctx.moveTo(0, -this.size);
                ctx.lineTo(0,  this.size);
                ctx.stroke();
                ctx.restore();
            }
        }

        const leaves = Array.from({ length: 30 }, () => new Leaf());

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            leaves.forEach(l => { l.update(); l.draw(); });
            requestAnimationFrame(animate);
        }
        animate();
    })();
    </script>

    @stack('scripts')
</body>
</html>