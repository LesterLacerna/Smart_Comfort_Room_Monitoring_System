@extends('layouts.app')

@section('page-title', 'Park QR Codes')

@push('styles')
<style>
    .qr-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .qr-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: #1a4731;
    }
    .qr-header p { font-size: 13px; color: #8a9a8e; margin-top: 4px; }
    .print-btn {
        padding: 10px 24px;
        background: #1a4731;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }
    .print-btn:hover { background: #2d6a4f; }

    .qr-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }
    .qr-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        transition: transform 0.2s;
    }
    .qr-card:hover { transform: translateY(-3px); }
    .qr-card img {
        width: 150px;
        height: 150px;
        margin-bottom: 12px;
        border-radius: 8px;
    }
    .qr-card .qr-icon { font-size: 22px; margin-bottom: 6px; }
    .qr-card h4 {
        font-size: 14px;
        color: #1a4731;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .qr-card .qr-url {
        font-size: 10px;
        color: #aaa;
        word-break: break-all;
        margin-bottom: 12px;
        line-height: 1.4;
    }
    .qr-card .preview-btn {
        display: inline-block;
        padding: 7px 16px;
        background: #e8f5e9;
        color: #2d6a4f;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s;
    }
    .qr-card .preview-btn:hover { background: #c8e6c9; }

    .section-title {
        font-size: 13px;
        font-weight: 700;
        color: #8a9a8e;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin: 24px 0 12px;
    }

    @media print {
        .print-btn, .preview-btn, .qr-header p { display: none; }
        .qr-card { box-shadow: none; border: 1px solid #ddd; break-inside: avoid; }
        .qr-grid { gap: 12px; }
    }
</style>
@endpush

@section('content')

<div class="qr-header">
    <div>
        <h2>🗺️ Park QR Codes</h2>
        <p>Print and place each QR code at its corresponding location in the park.</p>
    </div>
    <button class="print-btn" onclick="window.print()">🖨️ Print All QR Codes</button>
</div>

<!-- Gates -->
<div class="section-title">🚪 Gates</div>
<div class="qr-grid">
    @foreach($locations as $key => $info)
        @if(str_starts_with($key, 'gate'))
            @php $url = $baseUrl . '?loc=' . $key; @endphp
            <div class="qr-card">
                <div class="qr-icon">{{ $info['icon'] }}</div>
                <img src="https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl={{ urlencode($url) }}&choe=UTF-8"
                     alt="QR for {{ $info['label'] }}">
                <h4>{{ $info['label'] }}</h4>
                <div class="qr-url">{{ $url }}</div>
                <a href="{{ $url }}" target="_blank" class="preview-btn">Preview →</a>
            </div>
        @endif
    @endforeach
</div>

<!-- Lamp Posts -->
<div class="section-title">💡 Lamp Posts</div>
<div class="qr-grid">
    @foreach($locations as $key => $info)
        @if(str_starts_with($key, 'lamp'))
            @php $url = $baseUrl . '?loc=' . $key; @endphp
            <div class="qr-card">
                <div class="qr-icon">{{ $info['icon'] }}</div>
                <img src="https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl={{ urlencode($url) }}&choe=UTF-8"
                     alt="QR for {{ $info['label'] }}">
                <h4>{{ $info['label'] }}</h4>
                <div class="qr-url">{{ $url }}</div>
                <a href="{{ $url }}" target="_blank" class="preview-btn">Preview →</a>
            </div>
        @endif
    @endforeach
</div>

@endsection