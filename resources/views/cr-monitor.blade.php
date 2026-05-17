@extends('layouts.app')

@section('page-title', 'CR Monitor')

@push('styles')
<style>
    /* ── Animated background ── */
    body { position: relative; overflow-x: hidden; }

    .bg-animated {
        position: fixed;
        inset: 0;
        background: linear-gradient(160deg, #c8d84a 0%, #b5cc2e 40%, #a8c21e 100%);
        z-index: -2;
    }

    #leaf-canvas {
        position: fixed;
        inset: 0;
        z-index: -1;
        pointer-events: none;
    }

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

    /* ── Original monitor styles (unchanged) ── */
    .monitor-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 28px;
        margin-bottom: 32px;
    }

    .monitor-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 48px 32px;
        text-align: center;
        box-shadow: 0 4px 24px rgba(26,71,49,0.08);
        transition: transform 0.3s;
        position: relative;
        overflow: hidden;
    }

    .monitor-card:hover { transform: translateY(-4px); }

    .monitor-card.available { border: 3px solid #52b788; }
    .monitor-card.available::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 6px;
        background: linear-gradient(90deg, #52b788, #2d6a4f);
    }

    .monitor-card.occupied { border: 3px solid #e63946; }
    .monitor-card.occupied::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 6px;
        background: linear-gradient(90deg, #e63946, #c1121f);
    }

    .monitor-emoji {
        font-size: 80px;
        margin-bottom: 20px;
        display: block;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0);    }
        50%       { transform: translateY(-8px); }
    }

    .monitor-cr-name {
        font-size: 13px;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 700;
        color: #8a9a8e;
        margin-bottom: 12px;
    }

    .monitor-status {
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .monitor-card.available .monitor-status { color: #2d6a4f; }
    .monitor-card.occupied  .monitor-status { color: #e63946; }

    .monitor-pill {
        display: inline-block;
        padding: 8px 24px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    .monitor-card.available .monitor-pill { background: #d8f3dc; color: #2d6a4f; }
    .monitor-card.occupied  .monitor-pill { background: rgba(230,57,70,0.1); color: #e63946; }

    .refresh-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 16px 28px;
        box-shadow: 0 4px 24px rgba(26,71,49,0.10);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        border-left: 5px solid #52b788;
    }

    .refresh-info {
        text-align: center;
        color: #2d6a4f;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin: 0;
    }

    .refresh-bar {
        width: 200px;
        height: 4px;
        background: #d8f3dc;
        border-radius: 10px;
        overflow: hidden;
        display: inline-block;
        vertical-align: middle;
    }

    .refresh-fill {
        height: 100%;
        background: #52b788;
        border-radius: 10px;
        animation: countdown 3s linear infinite;
    }

    @keyframes countdown {
        from { width: 100%; }
        to   { width: 0%;   }
    }

    .last-updated {
        background: #ffffff;
        border-radius: 16px;
        padding: 20px 28px;
        box-shadow: 0 4px 24px rgba(26,71,49,0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .last-updated-text { font-size: 13px; color: #8a9a8e; font-weight: 600; }
    .last-updated-time { font-size: 14px; color: #1a4731; font-weight: 800; }
</style>
@endpush

@section('content')

<!-- Background -->
<div class="bg-animated"></div>
<div class="bg-blob b1"></div>
<div class="bg-blob b2"></div>
<div class="bg-blob b3"></div>
<canvas id="leaf-canvas"></canvas>

<div class="refresh-card">
    <div class="refresh-info">
        <span>🔄 Auto-refreshing</span>
        <div class="refresh-bar"><div class="refresh-fill"></div></div>
        <span>every 3 seconds</span>
    </div>
</div>

<div class="monitor-grid">
    @foreach ($status as $cr => $state)
    <div class="monitor-card {{ strtolower($state) }}">
        <span class="monitor-emoji">
            {{ $state === 'AVAILABLE' ? '✅' : '🚫' }}
        </span>
        <div class="monitor-cr-name">Comfort Room — {{ $cr }}</div>
        <div class="monitor-status">{{ $state }}</div>
        <div class="monitor-pill">
            {{ $state === 'AVAILABLE' ? '🌿 Open for visitors' : '🔒 Currently occupied' }}
        </div>
    </div>
    @endforeach
</div>

<div class="last-updated">
    <div class="last-updated-text">🕐 Last checked</div>
    <div class="last-updated-time">{{ now()->format('h:i:s A') }}</div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    const canvas = document.getElementById('leaf-canvas');
    const ctx    = canvas.getContext('2d');
    function resize() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    const COLORS = ['rgba(180,200,30,0.22)','rgba(150,180,20,0.18)','rgba(200,220,50,0.20)','rgba(140,170,15,0.16)','rgba(100,140,10,0.14)','rgba(220,230,80,0.18)'];
    function rnd(a,b){return a+Math.random()*(b-a);}
    class Leaf {
        constructor(){this.reset(true);}
        reset(init=false){
            this.x=rnd(0,canvas.width); this.y=init?rnd(-200,canvas.height):-30;
            this.size=rnd(10,22); this.speedY=rnd(0.4,1.0); this.speedX=rnd(-0.4,0.4);
            this.angle=rnd(0,Math.PI*2); this.spin=rnd(-0.02,0.02);
            this.color=COLORS[Math.floor(Math.random()*COLORS.length)];
            this.sway=rnd(0.3,0.8); this.swayOffset=rnd(0,Math.PI*2); this.tick=0;
        }
        update(){
            this.tick+=0.02; this.x+=this.speedX+Math.sin(this.tick*this.sway+this.swayOffset)*0.5;
            this.y+=this.speedY; this.angle+=this.spin;
            if(this.y>canvas.height+40)this.reset();
        }
        draw(){
            ctx.save(); ctx.translate(this.x,this.y); ctx.rotate(this.angle);
            ctx.fillStyle=this.color; ctx.beginPath();
            ctx.moveTo(0,-this.size);
            ctx.bezierCurveTo(this.size*0.8,-this.size*0.5,this.size*0.8,this.size*0.5,0,this.size);
            ctx.bezierCurveTo(-this.size*0.8,this.size*0.5,-this.size*0.8,-this.size*0.5,0,-this.size);
            ctx.fill();
            ctx.strokeStyle='rgba(100,130,10,0.18)'; ctx.lineWidth=0.8;
            ctx.beginPath(); ctx.moveTo(0,-this.size); ctx.lineTo(0,this.size); ctx.stroke();
            ctx.restore();
        }
    }
    const leaves=Array.from({length:30},()=>new Leaf());
    function animate(){ctx.clearRect(0,0,canvas.width,canvas.height);leaves.forEach(l=>{l.update();l.draw();});requestAnimationFrame(animate);}
    animate();
})();
setTimeout(() => location.reload(), 3000);
</script>
@endpush