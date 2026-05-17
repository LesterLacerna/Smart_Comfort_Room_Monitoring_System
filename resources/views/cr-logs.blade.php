@extends('layouts.app')

@section('page-title', 'CR Logs History')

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

    /* ── Original logs styles (unchanged) ── */
    .filter-bar {
        background: #ffffff;
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 4px 24px rgba(26,71,49,0.08);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .filter-group { display: flex; align-items: center; gap: 8px; }
    .filter-label { font-size: 13px; font-weight: 700; color: #1a4731; }

    .filter-select {
        padding: 8px 14px;
        background: #d8f3dc;
        border: 2px solid transparent;
        border-radius: 10px;
        color: #1a4731;
        font-size: 13px;
        font-weight: 600;
        font-family: 'Nunito', sans-serif;
        outline: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    .filter-select:focus { border-color: #52b788; }

    .filter-input {
        padding: 8px 14px;
        background: #d8f3dc;
        border: 2px solid transparent;
        border-radius: 10px;
        color: #1a4731;
        font-size: 13px;
        font-weight: 600;
        font-family: 'Nunito', sans-serif;
        outline: none;
        transition: all 0.2s;
    }
    .filter-input:focus { border-color: #52b788; }

    .btn-filter {
        padding: 8px 20px;
        background: #2d6a4f;
        border: none;
        border-radius: 10px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        font-family: 'Nunito', sans-serif;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-filter:hover { background: #1a4731; }

    .table-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(26,71,49,0.08);
        overflow: hidden;
    }

    .table-header {
        padding: 24px 28px;
        border-bottom: 1px solid #f0f7f1;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .table-title { font-family: 'Playfair Display', serif; font-size: 18px; color: #1a4731; }

    .total-badge {
        padding: 4px 12px;
        background: #d8f3dc;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        color: #2d6a4f;
    }

    table { width: 100%; border-collapse: collapse; }

    thead th {
        padding: 14px 24px;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #8a9a8e;
        background: #f9fcfa;
        border-bottom: 1px solid #f0f7f1;
    }

    tbody tr { border-bottom: 1px solid #f0f7f1; transition: background 0.15s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #f9fcfa; }
    tbody td { padding: 16px 24px; font-size: 14px; color: #1a4731; font-weight: 600; }

    .cr-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        background: #d8f3dc;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        color: #2d6a4f;
    }

    .status-tag {
        display: inline-block;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .status-tag.occupied  { background: rgba(230,57,70,0.1); color: #e63946; }
    .status-tag.available { background: #d8f3dc; color: #2d6a4f; }

    .time-text { color: #8a9a8e; font-size: 13px; }

    .empty-state { text-align: center; padding: 60px 24px; color: #a0b5a8; }
    .empty-state .empty-icon { font-size: 48px; margin-bottom: 16px; }
    .empty-state p { font-size: 15px; font-weight: 600; }

    .pagination-wrap {
        padding: 20px 24px;
        border-top: 1px solid #f0f7f1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    /* Results count text */
    .pagination-wrap p {
        font-size: 12px;
        color: #8a9a8e;
        font-weight: 600;
        margin: 0;
    }

    /* Hide SVG arrow icons Laravel renders */
    .pagination-wrap svg { display: none !important; }

    /* Flex row of page buttons */
    .pagination-wrap .flex { display: flex !important; flex-wrap: wrap; justify-content: center; gap: 6px; }

    /* Hide the "Previous" / "Next" text spans inside buttons */
    .pagination-wrap .flex-1 { display: none !important; }

    /* Every clickable page link */
    .pagination-wrap a {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        background: #d8f3dc;
        color: #2d6a4f;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: none !important;
        box-shadow: none !important;
        transition: all 0.2s;
    }
    .pagination-wrap a:hover {
        background: #2d6a4f;
        color: #ffffff;
    }

    /* Active / current page */
    .pagination-wrap span[aria-current="page"] > span {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        background: #2d6a4f;
        color: #ffffff;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        border: none !important;
        box-shadow: none !important;
    }

    /* Disabled prev/next */
    .pagination-wrap span[aria-disabled] > span {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        background: #f0f0f0;
        color: #ccc;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: not-allowed;
        border: none !important;
    }

    /* Previous / Next link buttons — show as ← → */
    .pagination-wrap a[rel="prev"]::before { content: '←'; }
    .pagination-wrap a[rel="next"]::after  { content: '→'; }
</style>
@endpush

@section('content')

<!-- Background -->
<div class="bg-animated"></div>
<div class="bg-blob b1"></div>
<div class="bg-blob b2"></div>
<div class="bg-blob b3"></div>
<canvas id="leaf-canvas"></canvas>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" action="/cr-logs" style="display:flex; align-items:center; gap:16px; flex-wrap:wrap; width:100%">

        <div class="filter-group">
            <span class="filter-label">🚻 CR:</span>
            <select name="cr" class="filter-select">
                <option value="">All</option>
                <option value="CR1" {{ request('cr') == 'CR1' ? 'selected' : '' }}>CR1</option>
                <option value="CR2" {{ request('cr') == 'CR2' ? 'selected' : '' }}>CR2</option>
            </select>
        </div>

        <div class="filter-group">
            <span class="filter-label">📊 Status:</span>
            <select name="status" class="filter-select">
                <option value="">All</option>
                <option value="OCCUPIED"  {{ request('status') == 'OCCUPIED'  ? 'selected' : '' }}>Occupied</option>
                <option value="AVAILABLE" {{ request('status') == 'AVAILABLE' ? 'selected' : '' }}>Available</option>
            </select>
        </div>

        <div class="filter-group">
            <span class="filter-label">📅 Date:</span>
            <input type="date" name="date" class="filter-input" value="{{ request('date') }}">
        </div>

        <button type="submit" class="btn-filter">🔍 Filter</button>

        @if(request()->hasAny(['cr', 'status', 'date']))
            <a href="/cr-logs" class="btn-filter" style="background:#8a9a8e; text-decoration:none;">✕ Clear</a>
        @endif

    </form>
</div>

<!-- Table -->
<div class="table-card">
    <div class="table-header">
        <div class="table-title">📋 Comfort Room Logs</div>
        <div class="total-badge">{{ $logs->total() }} records</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>CR Number</th>
                <th>Status</th>
                <th>Date & Time</th>
                <th>Next Change</th>
                <th>Duration</th>
                <th>Time Ago</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($logs as $index => $log)
            <tr>
                <td style="color:#a0b5a8">{{ $logs->firstItem() + $index }}</td>
                <td><span class="cr-tag">🚻 {{ $log->cr_number }}</span></td>
                <td>
                    <span class="status-tag {{ strtolower($log->status) }}">
                        {{ $log->status === 'OCCUPIED' ? '🔴' : '🟢' }} {{ $log->status }}
                    </span>
                </td>
                <td class="time-text">{{ \Carbon\Carbon::parse($log->logged_at)->format('M d, Y h:i:s A') }}</td>
                <td class="time-text">
                    @if ($log->next_change_at)
                        {{ $log->next_change_at->format('M d, Y h:i:s A') }}
                        <div style="color:#8a9a8e; font-size:0.85rem; margin-top:4px;">
                            {{ $log->next_status === 'AVAILABLE' ? 'Available again' : 'Occupied again' }}
                        </div>
                    @else
                        {{ $log->status === 'OCCUPIED' ? 'Still occupied' : 'Still available' }}
                    @endif
                </td>
                <td class="time-text">{{ $log->duration ?? 'Ongoing' }}</td>
                <td class="time-text">{{ \Carbon\Carbon::parse($log->logged_at)->diffForHumans() }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <div class="empty-icon">🌿</div>
                        <p>No logs found</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($logs->hasPages())
    <div class="pagination-wrap">
        {{ $logs->appends(request()->query())->links('pagination::tailwind') }}
    </div>
    @endif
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