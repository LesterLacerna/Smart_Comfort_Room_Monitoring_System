@extends('layouts.app')

@section('page-title', 'Dashboard')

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

    /* ── Original dashboard styles (unchanged) ── */
    .welcome-banner {
        background: linear-gradient(135deg, #2d6a4f 0%, #1a4731 100%);
        border-radius: 20px;
        padding: 36px 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
        animation: welcomeSlideIn 1s ease-out;
    }

    @keyframes welcomeSlideIn {
        0%   { opacity: 0; transform: translateY(-30px); }
        100% { opacity: 1; transform: translateY(0);     }
    }

    .welcome-banner::before {
        content: '🌳';
        position: absolute;
        right: 40px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 100px;
        opacity: 0.15;
        animation: treeFloat 3s ease-in-out infinite;
    }

    @keyframes treeFloat {
        0%, 100% { transform: translateY(-50%) scale(1);    }
        50%       { transform: translateY(-50%) scale(1.05); }
    }

    .welcome-text h2 {
        font-family: 'Playfair Display', serif;
        color: #ffffff;
        font-size: 28px;
        margin-bottom: 8px;
        animation: textFadeIn 1.5s ease-out 0.3s both;
    }

    @keyframes textFadeIn {
        0%   { opacity: 0; transform: translateX(-20px); }
        100% { opacity: 1; transform: translateX(0);     }
    }

    .welcome-text p {
        color: rgba(255,255,255,0.65);
        font-size: 14px;
        animation: textFadeIn 1.5s ease-out 0.6s both;
    }

    .welcome-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: rgba(255,255,255,0.12);
        border-radius: 20px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        position: relative;
        z-index: 1;
        animation: badgeSlideIn 1s ease-out 0.8s both;
    }

    @keyframes badgeSlideIn {
        0%   { opacity: 0; transform: translateX(30px); }
        100% { opacity: 1; transform: translateX(0);    }
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 24px rgba(26,71,49,0.08);
        position: relative;
        overflow: hidden;
        transition: transform 0.2s;
    }

    .stat-card:hover { transform: translateY(-3px); }

    .stat-card::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 4px;
        background: var(--accent-color);
        border-radius: 0 0 16px 16px;
    }

    .stat-card.green  { --accent-color: #52b788; }
    .stat-card.red    { --accent-color: #e63946; }
    .stat-card.yellow { --accent-color: #f9a825; }
    .stat-card.blue   { --accent-color: #4895ef; }

    .stat-icon  { font-size: 32px; margin-bottom: 12px; }
    .stat-value { font-size: 32px; font-weight: 800; color: #1a4731; line-height: 1; margin-bottom: 4px; }
    .stat-label { font-size: 13px; color: #8a9a8e; font-weight: 600; }
</style>
@endpush

@section('content')

<!-- Welcome Banner -->
<div class="bg-animated"></div>
<div class="bg-blob b1"></div>
<div class="bg-blob b2"></div>
<div class="bg-blob b3"></div>
<canvas id="leaf-canvas"></canvas>

<div class="welcome-banner">
    <div class="welcome-text">
        <h2>Welcome back, {{ auth('admin')->user()->name }}! 🌿</h2>
        <p>Here's what's happening at the park comfort rooms today.</p>
    </div>
    <div class="welcome-badge">
        📅 {{ now()->format('l, F d Y') }}
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card green">
        <div class="stat-icon">📊</div>
        <div class="stat-value">{{ $totalLogs }}</div>
        <div class="stat-label">Total Entries Today</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon">🟢</div>
        <div class="stat-value">{{ $availableCount }}</div>
        <div class="stat-label">Available Times</div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon">🔴</div>
        <div class="stat-value">{{ $occupiedCount }}</div>
        <div class="stat-label">Occupied Times</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-icon">🚻</div>
        <div class="stat-value">2</div>
        <div class="stat-label">CR Stalls Monitored</div>
    </div>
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
</script>
@endpush