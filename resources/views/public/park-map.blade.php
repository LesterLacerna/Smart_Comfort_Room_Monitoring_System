@extends('layouts.public')

@section('page-title', 'Park CR Finder — Find Nearest Comfort Room')

@push('styles')
<style>
    .map-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
    }

    .map-instructions {
        background: #e8f5e9;
        border: 1px solid #a5d6a7;
        border-radius: 12px;
        padding: 12px 20px;
        font-size: 14px;
        color: #2d6a4f;
        text-align: center;
        width: 100%;
        box-sizing: border-box;
    }

    .map-container {
        position: relative;
        width: 100%;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(0,0,0,0.12);
        background: #ffffff;
        padding: 12px;
        box-sizing: border-box;
        border: 1px solid #e0e0e0;
        /* Prevent native browser zoom/scroll on the map */
        touch-action: none;
    }

    #park-map {
        display: block;
        width: 100%;
        height: auto;
        cursor: crosshair;
        border-radius: 8px;
        /* Prevent text selection while panning */
        user-select: none;
        -webkit-user-select: none;
    }

    /* Zoom hint badge */
    .zoom-hint {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: rgba(255,255,255,0.92);
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 11px;
        color: #666;
        pointer-events: none;
        display: flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        transition: opacity 0.4s;
    }
    .zoom-hint.hidden { opacity: 0; }

    /* Zoom controls */
    .zoom-controls {
        position: absolute;
        top: 20px;
        right: 20px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        z-index: 10;
    }
    .zoom-btn {
        width: 32px;
        height: 32px;
        background: rgba(255,255,255,0.95);
        border: 1px solid #ddd;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 500;
        cursor: pointer;
        color: #1a4731;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        line-height: 1;
        transition: background 0.15s, transform 0.1s;
        -webkit-tap-highlight-color: transparent;
    }
    .zoom-btn:active { background: #e8f5e9; transform: scale(0.93); }

    .cr-status-bar { display: flex; gap: 12px; width: 100%; }

    .cr-pill {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: border-color 0.4s;
    }
    .cr-pill .dot {
        width: 14px; height: 14px;
        border-radius: 50%; flex-shrink: 0;
        transition: background 0.4s;
    }
    .cr-pill.available { border-left: 4px solid #52b788; }
    .cr-pill.occupied  { border-left: 4px solid #e63946; }
    .cr-pill.available .dot { background: #52b788; }
    .cr-pill.occupied  .dot { background: #e63946; }
    .cr-pill .cr-label { color: #1a4731; }
    .cr-pill .cr-state {
        margin-left: auto; font-size: 12px;
        text-transform: uppercase; letter-spacing: 0.05em;
    }
    .cr-pill.available .cr-state { color: #52b788; }
    .cr-pill.occupied  .cr-state { color: #e63946; }

    .path-info {
        width: 100%;
        padding: 14px 20px;
        border-radius: 10px;
        background: #1a4731;
        color: #fff;
        font-size: 14px;
        text-align: center;
        display: none;
        line-height: 1.6;
        box-sizing: border-box;
    }
    .path-info.visible { display: block; }

    .reset-btn {
        padding: 10px 28px;
        background: #2d6a4f; color: #fff;
        border: none; border-radius: 8px;
        font-size: 14px; font-weight: 600;
        cursor: pointer; display: none;
        transition: background 0.2s;
    }
    .reset-btn:hover   { background: #1a4731; }
    .reset-btn.visible { display: inline-block; }

    .live-badge {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 11px; color: #52b788; font-weight: 600;
        padding: 4px 10px; background: #e8f5e9;
        border-radius: 20px; margin-bottom: 4px;
    }
    .live-dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: #52b788; animation: pulse 1.5s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: 0.4; transform: scale(0.7); }
    }

    /* Banner shown when accessed via QR scan */
    .qr-banner {
        width: 100%;
        padding: 10px 16px;
        background: #1565C0;
        color: #fff;
        border-radius: 10px;
        font-size: 13px;
        text-align: center;
        display: none;
        box-sizing: border-box;
    }
    .qr-banner.visible { display: block; }
</style>
@endpush

@section('content')
<div class="map-wrapper">

    <!-- QR location banner (only visible when accessed via QR) -->
    <div class="qr-banner" id="qr-banner"></div>

    <!-- Live CR status -->
    <div style="width:100%; display:flex; flex-direction:column; gap:8px;">
        <div><span class="live-badge"><span class="live-dot"></span> Live status</span></div>
        <div class="cr-status-bar">
            <div class="cr-pill available" id="pill-cr1">
                <div class="dot"></div>
                <span class="cr-label">CR 1</span>
                <span class="cr-state" id="state-cr1">Checking…</span>
            </div>
            <div class="cr-pill available" id="pill-cr2">
                <div class="dot"></div>
                <span class="cr-label">CR 2</span>
                <span class="cr-state" id="state-cr2">Checking…</span>
            </div>
        </div>
    </div>

    <div class="map-instructions" id="map-instructions">
        👆 Tap anywhere on the map to set your location — we'll find the nearest available CR.
    </div>

    <div class="map-container" id="map-container">

        <!-- Zoom buttons -->
        <div class="zoom-controls">
            <button class="zoom-btn" id="btn-zoom-in"  aria-label="Zoom in">+</button>
            <button class="zoom-btn" id="btn-zoom-out" aria-label="Zoom out">−</button>
            <button class="zoom-btn" id="btn-zoom-reset" aria-label="Reset zoom" style="font-size:13px;">⊙</button>
        </div>

        <!-- Zoom/pan hint -->
        <div class="zoom-hint" id="zoom-hint">🤏 Pinch to zoom</div>

        <svg id="park-map" viewBox="0 0 780 580" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <marker id="ar" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                    <path d="M2 1L8 5L2 9" fill="none" stroke="context-stroke" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </marker>
                <pattern id="bp" x="0" y="0" width="24" height="12" patternUnits="userSpaceOnUse">
                    <rect width="24" height="12" fill="#7B3A10"/>
                    <rect x="1" y="1" width="10" height="4.5" fill="#B5612E" rx="0.5"/>
                    <rect x="13" y="1" width="10" height="4.5" fill="#B5612E" rx="0.5"/>
                    <rect x="7" y="7" width="10" height="4" fill="#B5612E" rx="0.5"/>
                    <rect x="-5" y="7" width="10" height="4" fill="#B5612E" rx="0.5"/>
                    <rect x="19" y="7" width="10" height="4" fill="#B5612E" rx="0.5"/>
                </pattern>
                <pattern id="gp" x="0" y="0" width="8" height="8" patternUnits="userSpaceOnUse">
                    <rect width="8" height="8" fill="#2E7D32"/>
                    <line x1="2" y1="0" x2="2" y2="8" stroke="#1B5E20" stroke-width="0.6"/>
                    <line x1="6" y1="0" x2="6" y2="8" stroke="#1B5E20" stroke-width="0.6"/>
                </pattern>
                <pattern id="fh" x="0" y="0" width="16" height="10" patternUnits="userSpaceOnUse">
                    <rect width="16" height="10" fill="#5D4037"/>
                    <rect x="1" y="1" width="6" height="8" fill="#795548" rx="1"/>
                    <rect x="9" y="1" width="6" height="8" fill="#795548" rx="1"/>
                </pattern>
                <pattern id="fv" x="0" y="0" width="10" height="16" patternUnits="userSpaceOnUse">
                    <rect width="10" height="16" fill="#5D4037"/>
                    <rect x="1" y="1" width="8" height="6" fill="#795548" rx="1"/>
                    <rect x="1" y="9" width="8" height="6" fill="#795548" rx="1"/>
                </pattern>
            </defs>

            <!-- FENCE -->
            <rect x="40" y="35" width="700" height="10" fill="url(#fh)" rx="2"/>
            <rect x="40" y="525" width="700" height="10" fill="url(#fh)" rx="2"/>
            <rect x="40" y="35" width="10" height="500" fill="url(#fv)" rx="2"/>
            <rect x="730" y="35" width="10" height="500" fill="url(#fv)" rx="2"/>
            <rect x="40" y="35" width="700" height="500" rx="4" fill="none" stroke="#4E342E" stroke-width="2"/>

            <!-- CROSS PATH -->
            <rect x="355" y="45" width="70" height="490" fill="url(#bp)"/>
            <rect x="50" y="248" width="680" height="64" fill="url(#bp)"/>
            <line x1="355" y1="45" x2="355" y2="535" stroke="#5C2A08" stroke-width="1.2"/>
            <line x1="425" y1="45" x2="425" y2="535" stroke="#5C2A08" stroke-width="1.2"/>
            <line x1="50" y1="248" x2="730" y2="248" stroke="#5C2A08" stroke-width="1.2"/>
            <line x1="50" y1="312" x2="730" y2="312" stroke="#5C2A08" stroke-width="1.2"/>

            <!-- GRASS ZONES -->
            <rect x="50" y="45" width="305" height="203" fill="url(#gp)" stroke="#1B5E20" stroke-width="0.8"/>
            <rect x="425" y="45" width="305" height="203" fill="url(#gp)" stroke="#1B5E20" stroke-width="0.8"/>
            <rect x="50" y="312" width="305" height="213" fill="url(#gp)" stroke="#1B5E20" stroke-width="0.8"/>
            <rect x="425" y="312" width="305" height="213" fill="url(#gp)" stroke="#1B5E20" stroke-width="0.8"/>

            <!-- GATES -->
            <rect x="363" y="35" width="54" height="16" fill="#4E342E" rx="2"/>
            <rect x="366" y="37" width="22" height="12" fill="#6D4C41" rx="1"/>
            <rect x="391" y="37" width="22" height="12" fill="#6D4C41" rx="1"/>
            <line x1="377" y1="37" x2="377" y2="49" stroke="#8D6E63" stroke-width="1"/>
            <line x1="402" y1="37" x2="402" y2="49" stroke="#8D6E63" stroke-width="1"/>
            <text x="390" y="30" text-anchor="middle" fill="#5D4037" font-size="10" font-weight="500" font-family="sans-serif">Gate</text>

            <rect x="363" y="525" width="54" height="16" fill="#4E342E" rx="2"/>
            <rect x="366" y="527" width="22" height="12" fill="#6D4C41" rx="1"/>
            <rect x="391" y="527" width="22" height="12" fill="#6D4C41" rx="1"/>
            <line x1="377" y1="527" x2="377" y2="539" stroke="#8D6E63" stroke-width="1"/>
            <line x1="402" y1="527" x2="402" y2="539" stroke="#8D6E63" stroke-width="1"/>
            <text x="390" y="553" text-anchor="middle" fill="#5D4037" font-size="10" font-weight="500" font-family="sans-serif">Gate</text>

            <rect x="34" y="256" width="16" height="54" fill="#4E342E" rx="2"/>
            <rect x="36" y="259" width="12" height="22" fill="#6D4C41" rx="1"/>
            <rect x="36" y="285" width="12" height="22" fill="#6D4C41" rx="1"/>
            <text x="27" y="283" text-anchor="middle" fill="#5D4037" font-size="10" font-weight="500" font-family="sans-serif" transform="rotate(-90,27,283)">Gate</text>

            <rect x="730" y="256" width="16" height="54" fill="#4E342E" rx="2"/>
            <rect x="732" y="259" width="12" height="22" fill="#6D4C41" rx="1"/>
            <rect x="732" y="285" width="12" height="22" fill="#6D4C41" rx="1"/>
            <text x="753" y="283" text-anchor="middle" fill="#5D4037" font-size="10" font-weight="500" font-family="sans-serif" transform="rotate(90,753,283)">Gate</text>

            <!-- FOUNTAIN -->
            <circle cx="390" cy="280" r="28" fill="#1565C0" stroke="#0D47A1" stroke-width="1.5"/>
            <circle cx="390" cy="280" r="20" fill="#1976D2"/>
            <circle cx="390" cy="280" r="12" fill="#42A5F5"/>
            <circle cx="390" cy="280" r="5"  fill="#90CAF9"/>

            <!-- CR1 -->
            <rect id="cr1-rect" x="255" y="168" width="80" height="55" fill="#C62828" stroke="#B71C1C" stroke-width="1" rx="2"/>
            <line x1="255" y1="172" x2="335" y2="172" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="176" x2="335" y2="176" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="180" x2="335" y2="180" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="184" x2="335" y2="184" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="188" x2="335" y2="188" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="192" x2="335" y2="192" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="196" x2="335" y2="196" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="200" x2="335" y2="200" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="204" x2="335" y2="204" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="208" x2="335" y2="208" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="255" y1="212" x2="335" y2="212" stroke="#EF9A9A" stroke-width="0.8"/>
            <text x="295" y="199" text-anchor="middle" fill="#FFCDD2" font-size="11" font-weight="500" font-family="sans-serif">CR 1</text>
            <circle id="cr1-indicator" cx="325" cy="172" r="6" fill="#52b788" stroke="#fff" stroke-width="1.5"/>

            <!-- Upper Left Tree -->
            <circle cx="80" cy="75" r="22" fill="#2E7D32" stroke="#1B5E20" stroke-width="1"/>
            <circle cx="80" cy="75" r="14" fill="#388E3C"/>
            <rect x="76" y="97" width="8" height="12" fill="#5D4037"/>
            <circle cx="68" cy="68" r="5" fill="#E64A19"/>
            <circle cx="90" cy="73" r="5" fill="#E64A19"/>
            <circle cx="78" cy="85" r="4" fill="#E64A19"/>

            <!-- Upper Left Lamp -->
            <rect x="71" y="218" width="4" height="20" fill="#546E7A"/>
            <rect x="66" y="214" width="14" height="6" fill="#78909C" rx="2"/>
            <circle cx="73" cy="211" r="5" fill="#E64A19" stroke="#BF360C" stroke-width="0.8"/>

            <!-- CR2 -->
            <rect id="cr2-rect" x="445" y="168" width="80" height="55" fill="#C62828" stroke="#B71C1C" stroke-width="1" rx="2"/>
            <line x1="445" y1="172" x2="525" y2="172" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="176" x2="525" y2="176" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="180" x2="525" y2="180" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="184" x2="525" y2="184" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="188" x2="525" y2="188" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="192" x2="525" y2="192" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="196" x2="525" y2="196" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="200" x2="525" y2="200" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="204" x2="525" y2="204" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="208" x2="525" y2="208" stroke="#EF9A9A" stroke-width="0.8"/>
            <line x1="445" y1="212" x2="525" y2="212" stroke="#EF9A9A" stroke-width="0.8"/>
            <text x="485" y="199" text-anchor="middle" fill="#FFCDD2" font-size="11" font-weight="500" font-family="sans-serif">CR 2</text>
            <circle id="cr2-indicator" cx="515" cy="172" r="6" fill="#52b788" stroke="#fff" stroke-width="1.5"/>

            <!-- Upper Right Lamp -->
            <rect x="432" y="218" width="4" height="20" fill="#546E7A"/>
            <rect x="427" y="214" width="14" height="6" fill="#78909C" rx="2"/>
            <circle cx="434" cy="211" r="5" fill="#E64A19" stroke="#BF360C" stroke-width="0.8"/>

            <!-- Upper Right Bush -->
            <circle cx="700" cy="218" r="16" fill="#388E3C" stroke="#2E7D32" stroke-width="1"/>
            <circle cx="714" cy="212" r="12" fill="#2E7D32" stroke="#1B5E20" stroke-width="0.8"/>
            <circle cx="694" cy="204" r="11" fill="#388E3C" stroke="#2E7D32" stroke-width="0.8"/>

            <!-- Lower Left Lamp -->
            <rect x="342" y="322" width="4" height="20" fill="#546E7A"/>
            <rect x="337" y="318" width="14" height="6" fill="#78909C" rx="2"/>
            <circle cx="344" cy="315" r="5" fill="#E64A19" stroke="#BF360C" stroke-width="0.8"/>

            <!-- Lower Left Bench 1 -->
            <rect x="58" y="390" width="18" height="70" fill="#81D4FA" stroke="#0288D1" stroke-width="1" rx="2"/>
            <rect x="76" y="390" width="7"  height="70" fill="#4FC3F7" stroke="#0288D1" stroke-width="1" rx="1"/>

            <!-- Lower Left Bench 2 -->
            <rect x="100" y="500" width="70" height="7"  fill="#4FC3F7" stroke="#0288D1" stroke-width="1" rx="1"/>
            <rect x="100" y="507" width="70" height="18" fill="#81D4FA" stroke="#0288D1" stroke-width="1" rx="2"/>

            <!-- Lower Left Bush -->
            <circle cx="325" cy="494" r="16" fill="#388E3C" stroke="#2E7D32" stroke-width="1"/>
            <circle cx="338" cy="486" r="12" fill="#2E7D32" stroke="#1B5E20" stroke-width="0.8"/>
            <circle cx="314" cy="483" r="11" fill="#388E3C" stroke="#2E7D32" stroke-width="0.8"/>

            <!-- Lower Right Tree -->
            <circle cx="578" cy="422" r="26" fill="#2E7D32" stroke="#1B5E20" stroke-width="1"/>
            <circle cx="578" cy="422" r="17" fill="#388E3C"/>
            <rect x="574" y="448" width="8" height="14" fill="#5D4037"/>
            <circle cx="566" cy="414" r="5.5" fill="#E64A19"/>
            <circle cx="590" cy="420" r="5.5" fill="#E64A19"/>
            <circle cx="576" cy="436" r="4.5"  fill="#E64A19"/>

            <!-- Lower Right Lamp -->
            <rect x="717" y="322" width="4" height="20" fill="#546E7A"/>
            <rect x="712" y="318" width="14" height="6" fill="#78909C" rx="2"/>
            <circle cx="719" cy="315" r="5" fill="#E64A19" stroke="#BF360C" stroke-width="0.8"/>

            <!-- COMPASS -->
            <text x="748" y="55" text-anchor="middle" fill="#546E7A" font-size="13" font-weight="500" font-family="sans-serif">N</text>
            <line x1="748" y1="60" x2="748" y2="74" stroke="#546E7A" stroke-width="1.5" marker-end="url(#ar)"/>

            <!-- PATH OVERLAY -->
            <polyline id="nav-path" points="" fill="none" stroke="#FFD600" stroke-width="4"
                      stroke-linecap="round" stroke-linejoin="round"
                      stroke-dasharray="10 6" opacity="0.9"/>

            <!-- USER MARKER -->
            <g id="user-marker" style="display:none">
                <circle r="10" fill="#1976D2" stroke="#fff" stroke-width="2" opacity="0.9"/>
                <circle r="4"  fill="#fff"/>
                <text y="22" text-anchor="middle" fill="#1976D2" font-size="10" font-weight="600" font-family="sans-serif">You</text>
            </g>

            <!-- TARGET CR MARKER -->
            <g id="target-marker" style="display:none">
                <circle r="12" fill="#52b788" stroke="#fff" stroke-width="2" opacity="0.9"/>
                <text y="4" text-anchor="middle" fill="#fff" font-size="12" font-family="sans-serif">🚻</text>
                <text y="24" text-anchor="middle" fill="#52b788" font-size="10" font-weight="600" font-family="sans-serif" id="target-label">CR1</text>
            </g>
        </svg>
    </div>

    <div class="path-info" id="path-info"></div>
    <button class="reset-btn" id="reset-btn" onclick="resetMap()">↩ Tap again</button>

</div>
@endsection

@push('scripts')
<script>
const GRID_COLS = 78;
const GRID_ROWS = 58;
const CELL      = 10;

// ── QR Preset locations (8 total: 4 gates + 4 lamps) ──
const PRESET_LOCATIONS = {
    'gate-top':          { x: 390, y: 70,  label: 'Top Gate'              },
    'gate-bottom':       { x: 390, y: 510, label: 'Bottom Gate'           },
    'gate-left':         { x: 75,  y: 280, label: 'Left Gate'             },
    'gate-right':        { x: 710, y: 280, label: 'Right Gate'            },
    'lamp-upper-left':   { x: 73,  y: 220, label: 'Lamp Post — Upper Left'  },
    'lamp-upper-right':  { x: 434, y: 220, label: 'Lamp Post — Upper Right' },
    'lamp-lower-left':   { x: 344, y: 320, label: 'Lamp Post — Lower Left'  },
    'lamp-lower-right':  { x: 719, y: 320, label: 'Lamp Post — Lower Right' },
};

// ── CR entrance points ──
const CR_ENTRANCES = {
    CR1: { x: 295, y: 230 },
    CR2: { x: 485, y: 230 },
};

// ── Obstacles ──
const OBSTACLES = [
    { x:40,  y:35,  w:700, h:10  },
    { x:40,  y:525, w:700, h:10  },
    { x:40,  y:35,  w:10,  h:500 },
    { x:730, y:35,  w:10,  h:500 },
    { x:255, y:168, w:80,  h:55  },
    { x:445, y:168, w:80,  h:55  },
    { x:58,  y:53,  w:44,  h:44  },
    { x:682, y:198, w:48,  h:36  },
    { x:298, y:473, w:50,  h:36  },
    { x:552, y:396, w:52,  h:66  },
    { x:58,  y:390, w:25,  h:70  },
    { x:100, y:497, w:70,  h:28  },
];

const grid = [];
for (let r = 0; r < GRID_ROWS; r++) grid[r] = new Array(GRID_COLS).fill(true);
OBSTACLES.forEach(ob => {
    const c0 = Math.floor(ob.x/CELL), r0 = Math.floor(ob.y/CELL);
    const c1 = Math.ceil((ob.x+ob.w)/CELL), r1 = Math.ceil((ob.y+ob.h)/CELL);
    for (let r=r0;r<r1;r++) for (let c=c0;c<c1;c++)
        if (r>=0&&r<GRID_ROWS&&c>=0&&c<GRID_COLS) grid[r][c]=false;
});

// ── A* ──
function heuristic(a,b){return Math.abs(a.r-b.r)+Math.abs(a.c-b.c);}
function astar(startR,startC,endR,endC){
    const key=(r,c)=>r*GRID_COLS+c;
    const open=new Map(),closed=new Set(),gScore={},parent={};
    const sk=key(startR,startC); gScore[sk]=0;
    open.set(sk,{r:startR,c:startC,f:heuristic({r:startR,c:startC},{r:endR,c:endC})});
    while(open.size>0){
        let ck=null,cn=null;
        for(const[k,v]of open)if(!ck||v.f<cn.f){ck=k;cn=v;}
        open.delete(ck);closed.add(ck);
        if(cn.r===endR&&cn.c===endC){
            const path=[];let k=ck;
            while(k!==undefined){path.unshift({r:Math.floor(k/GRID_COLS),c:k%GRID_COLS});k=parent[k];}
            return path;
        }
        for(const[dr,dc]of[[0,1],[0,-1],[1,0],[-1,0],[1,1],[1,-1],[-1,1],[-1,-1]]){
            const nr=cn.r+dr,nc=cn.c+dc;
            if(nr<0||nr>=GRID_ROWS||nc<0||nc>=GRID_COLS||!grid[nr][nc])continue;
            const nk=key(nr,nc);if(closed.has(nk))continue;
            const g=gScore[ck]+(dr!==0&&dc!==0?1.414:1);
            if(!open.has(nk)||g<(gScore[nk]??Infinity)){
                gScore[nk]=g;parent[nk]=ck;
                open.set(nk,{r:nr,c:nc,f:g+heuristic({r:nr,c:nc},{r:endR,c:endC})});
            }
        }
    }
    return null;
}
function smoothPath(p){
    if(p.length<3)return p;
    const o=[p[0]];
    for(let i=1;i<p.length-1;i++){
        const a=p[i-1],b=p[i],c=p[i+1];
        if((b.r-a.r)!==(c.r-b.r)||(b.c-a.c)!==(c.c-b.c))o.push(b);
    }
    o.push(p[p.length-1]);return o;
}
function pathToPoints(p){return p.map(n=>`${n.c*CELL+CELL/2},${n.r*CELL+CELL/2}`).join(' ');}

// ── CR Status polling ──
let crStatus={CR1:'AVAILABLE',CR2:'AVAILABLE'};
function fetchStatus(){
    fetch('{{ route("public.cr-status") }}')
        .then(r=>r.json()).then(d=>{crStatus=d;updateStatusUI();}).catch(()=>{});
}
function updateStatusUI(){
    ['CR1','CR2'].forEach(cr=>{
        const avail=crStatus[cr]==='AVAILABLE', id=cr.toLowerCase();
        document.getElementById('pill-'+id).className='cr-pill '+(avail?'available':'occupied');
        document.getElementById('state-'+id).textContent=avail?'Available':'Occupied';
        document.getElementById(id+'-indicator').setAttribute('fill',avail?'#52b788':'#e63946');
    });
}
fetchStatus();
setInterval(fetchStatus,5000);

// ── DOM refs ──
const svg         = document.getElementById('park-map');
const navPath     = document.getElementById('nav-path');
const userMarker  = document.getElementById('user-marker');
const targetMarker= document.getElementById('target-marker');
const pathInfo    = document.getElementById('path-info');
const resetBtn    = document.getElementById('reset-btn');
const zoomHint    = document.getElementById('zoom-hint');

// ── ViewBox zoom / pan state ──
const BASE_W = 780, BASE_H = 580;
const MAX_ZOOM = 4;
let vb = { x: 0, y: 0, w: BASE_W, h: BASE_H };

function applyVB() {
    svg.setAttribute('viewBox', `${vb.x} ${vb.y} ${vb.w} ${vb.h}`);
}
function clampVB() {
    vb.w = Math.min(BASE_W, Math.max(BASE_W / MAX_ZOOM, vb.w));
    vb.h = Math.min(BASE_H, Math.max(BASE_H / MAX_ZOOM, vb.h));
    vb.x = Math.max(0, Math.min(BASE_W - vb.w, vb.x));
    vb.y = Math.max(0, Math.min(BASE_H - vb.h, vb.y));
}

/** Convert a client-space point to SVG viewBox coordinates. */
function clientToSVG(cx, cy) {
    const pt = svg.createSVGPoint();
    pt.x = cx; pt.y = cy;
    return pt.matrixTransform(svg.getScreenCTM().inverse());
}

// ── Touch interaction state ──
let isPinching    = false;
let lastPinchD    = 0;
let panActive     = false;
let panTouchStart = null;
let panVBOrigin   = null;
let tapCandidate  = false;
let tapStart      = null;
const TAP_MOVE_THRESHOLD = 10; // px — movement beyond this cancels the tap

function getPinchDist(touches) {
    const dx = touches[0].clientX - touches[1].clientX;
    const dy = touches[0].clientY - touches[1].clientY;
    return Math.hypot(dx, dy);
}
function getPinchCenter(touches) {
    return {
        x: (touches[0].clientX + touches[1].clientX) / 2,
        y: (touches[0].clientY + touches[1].clientY) / 2,
    };
}

// Hide zoom hint after first interaction
let hintHidden = false;
function hideHint() {
    if (hintHidden) return;
    hintHidden = true;
    zoomHint.classList.add('hidden');
}

// ── Unified touch handler ──
svg.addEventListener('touchstart', e => {
    e.preventDefault();
    hideHint();

    if (e.touches.length >= 2) {
        // Begin pinch
        isPinching    = true;
        tapCandidate  = false;
        panActive     = false;
        lastPinchD    = getPinchDist(e.touches);
    } else {
        // Single-finger: could be a tap or a pan
        isPinching    = false;
        tapCandidate  = true;
        panActive     = true;
        tapStart      = { x: e.touches[0].clientX, y: e.touches[0].clientY };
        panTouchStart = { x: e.touches[0].clientX, y: e.touches[0].clientY };
        panVBOrigin   = { ...vb };
    }
}, { passive: false });

svg.addEventListener('touchmove', e => {
    e.preventDefault();

    if (e.touches.length >= 2) {
        // ── Pinch zoom ──
        isPinching   = true;
        tapCandidate = false;

        const d = getPinchDist(e.touches);
        const c = getPinchCenter(e.touches);
        const pivot = clientToSVG(c.x, c.y);
        const ratio = lastPinchD / d;           // >1 = zoom out, <1 = zoom in

        const newW = vb.w * ratio;
        const newH = vb.h * ratio;
        // Keep pivot point stationary
        vb.x = pivot.x - (pivot.x - vb.x) * (newW / vb.w);
        vb.y = pivot.y - (pivot.y - vb.y) * (newH / vb.h);
        vb.w = newW;
        vb.h = newH;
        clampVB();
        applyVB();
        lastPinchD = d;

    } else if (e.touches.length === 1 && panActive) {
        // ── Single-finger pan / tap discrimination ──
        const dx = e.touches[0].clientX - panTouchStart.x;
        const dy = e.touches[0].clientY - panTouchStart.y;

        // If finger moved enough, it's a pan — cancel tap
        if (tapCandidate) {
            const moveD = Math.hypot(
                e.touches[0].clientX - tapStart.x,
                e.touches[0].clientY - tapStart.y
            );
            if (moveD > TAP_MOVE_THRESHOLD) tapCandidate = false;
        }

        // Only pan when zoomed in, so normal-zoom taps still feel natural
        if (!tapCandidate && vb.w < BASE_W - 1) {
            const rect = svg.getBoundingClientRect();
            vb.x = Math.max(0, Math.min(BASE_W - vb.w,
                panVBOrigin.x - dx * vb.w / rect.width));
            vb.y = Math.max(0, Math.min(BASE_H - vb.h,
                panVBOrigin.y - dy * vb.h / rect.height));
            applyVB();
        }
    }
}, { passive: false });

svg.addEventListener('touchend', e => {
    e.preventDefault();

    // Finger lifted after a pinch — don't fire tap
    if (isPinching) {
        if (e.touches.length < 2) isPinching = false;
        tapCandidate = false;
        panActive    = false;
        return;
    }

    if (tapCandidate && e.changedTouches.length > 0) {
        // Short tap — navigate
        const t   = e.changedTouches[0];
        const pt  = clientToSVG(t.clientX, t.clientY);
        if (pt.x >= 50 && pt.x <= 730 && pt.y >= 45 && pt.y <= 535) {
            placeUserAndNavigate(pt.x, pt.y);
        }
    }

    tapCandidate = false;
    panActive    = false;
}, { passive: false });

// ── Desktop: click to place + scroll to zoom ──
svg.addEventListener('click', e => {
    const pt = clientToSVG(e.clientX, e.clientY);
    if (pt.x < 50 || pt.x > 730 || pt.y < 45 || pt.y > 535) return;
    placeUserAndNavigate(pt.x, pt.y);
});

svg.addEventListener('wheel', e => {
    e.preventDefault();
    hideHint();
    const ratio  = e.deltaY > 0 ? 1.12 : 0.89;
    const pivot  = clientToSVG(e.clientX, e.clientY);
    const newW   = vb.w * ratio;
    const newH   = vb.h * ratio;
    vb.x = pivot.x - (pivot.x - vb.x) * (newW / vb.w);
    vb.y = pivot.y - (pivot.y - vb.y) * (newH / vb.h);
    vb.w = newW;
    vb.h = newH;
    clampVB();
    applyVB();
}, { passive: false });

// ── Zoom button controls ──
function zoomStep(factor) {
    hideHint();
    const cx = vb.x + vb.w / 2, cy = vb.y + vb.h / 2;
    vb.w *= factor; vb.h *= factor;
    vb.x = cx - vb.w / 2; vb.y = cy - vb.h / 2;
    clampVB();
    applyVB();
}
document.getElementById('btn-zoom-in').addEventListener('click',    () => zoomStep(0.65));
document.getElementById('btn-zoom-out').addEventListener('click',   () => zoomStep(1.54));
document.getElementById('btn-zoom-reset').addEventListener('click', () => {
    vb = { x: 0, y: 0, w: BASE_W, h: BASE_H };
    applyVB();
});

// ── Core navigate function ──
function placeUserAndNavigate(x, y) {
    let startC=Math.floor(x/CELL), startR=Math.floor(y/CELL);
    if (!grid[startR]?.[startC]) {
        outer: for (let d=1; d<6; d++) {
            for (const [dr,dc] of [[0,1],[0,-1],[1,0],[-1,0],[1,1],[1,-1],[-1,1],[-1,-1]]) {
                const nr=startR+dr*d, nc=startC+dc*d;
                if (nr>=0&&nr<GRID_ROWS&&nc>=0&&nc<GRID_COLS&&grid[nr][nc]) {
                    startR=nr; startC=nc; break outer;
                }
            }
        }
    }
    const available = Object.entries(crStatus)
        .filter(([,s]) => s === 'AVAILABLE').map(([cr]) => cr);
    if (available.length === 0) {
        pathInfo.innerHTML = '🚫 Both CRs are currently <strong>occupied</strong>. Please wait.';
        pathInfo.classList.add('visible');
        return;
    }
    let bestPath=null, bestCR=null;
    for (const cr of available) {
        const e = CR_ENTRANCES[cr];
        const path = astar(startR, startC, Math.floor(e.y/CELL), Math.floor(e.x/CELL));
        if (path && (!bestPath || path.length < bestPath.length)) { bestPath=path; bestCR=cr; }
    }
    if (!bestPath) {
        pathInfo.innerHTML = '⚠️ Could not calculate a path. Try tapping closer to a walkway.';
        pathInfo.classList.add('visible');
        return;
    }
    navPath.setAttribute('points', pathToPoints(smoothPath(bestPath)));
    userMarker.setAttribute('transform', `translate(${x},${y})`);
    userMarker.style.display = 'block';
    const e = CR_ENTRANCES[bestCR];
    targetMarker.setAttribute('transform', `translate(${e.x},${e.y})`);
    targetMarker.style.display = 'block';
    document.getElementById('target-label').textContent = bestCR;
    const steps = Math.round(bestPath.length * CELL / 70);
    pathInfo.innerHTML = `🧭 Head to <strong>${bestCR}</strong> — it's available! (~${steps} steps away)`;
    pathInfo.classList.add('visible');
    resetBtn.classList.add('visible');
    document.getElementById('map-instructions').textContent = `📍 Follow the yellow path to ${bestCR}.`;
}

// ── QR auto-placement ──
const urlParams = new URLSearchParams(window.location.search);
const locKey    = urlParams.get('loc');
if (locKey && PRESET_LOCATIONS[locKey]) {
    const preset = PRESET_LOCATIONS[locKey];
    const banner = document.getElementById('qr-banner');
    banner.innerHTML = `📍 QR scanned at: <strong>${preset.label}</strong> — calculating your path…`;
    banner.classList.add('visible');
    document.getElementById('map-instructions').textContent = '📡 Location detected from QR code…';
    setTimeout(() => placeUserAndNavigate(preset.x, preset.y), 900);
}

// ── Reset ──
function resetMap() {
    navPath.setAttribute('points', '');
    userMarker.style.display = targetMarker.style.display = 'none';
    pathInfo.classList.remove('visible');
    resetBtn.classList.remove('visible');
    document.getElementById('qr-banner').classList.remove('visible');
    document.getElementById('map-instructions').textContent =
        '👆 Tap anywhere on the map to set your location — we\'ll find the nearest available CR.';
}
</script>
@endpush