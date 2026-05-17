<?php

namespace App\Http\Controllers;

use App\Models\CRLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminController extends Controller
{
    // ─────────────────────────────
    // AUTH
    // ─────────────────────────────

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password!',
        ]);
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('/login');
    }

    // ─────────────────────────────
    // DASHBOARD
    // ─────────────────────────────

    public function dashboard()
    {
        $today = Carbon::today();

        $totalLogs      = CRLog::whereDate('logged_at', $today)->count();
        $occupiedCount  = CRLog::whereDate('logged_at', $today)->where('status', 'OCCUPIED')->count();
        $availableCount = CRLog::whereDate('logged_at', $today)->where('status', 'AVAILABLE')->count();

        return view('dashboard', compact(
            'totalLogs',
            'occupiedCount',
            'availableCount'
        ));
    }

    // ─────────────────────────────
    // CR MONITOR
    // ─────────────────────────────

    public function monitor()
    {
        $cr1 = CRLog::where('cr_number', 'CR1')->latest('logged_at')->first();
        $cr2 = CRLog::where('cr_number', 'CR2')->latest('logged_at')->first();

        $status = [
            'CR1' => $cr1 ? $cr1->status : 'AVAILABLE',
            'CR2' => $cr2 ? $cr2->status : 'AVAILABLE',
        ];

        return view('cr-monitor', compact('status'));
    }

    // ─────────────────────────────
    // CR LOGS HISTORY
    // ─────────────────────────────

    public function logs(Request $request)
    {
        $query = CRLog::orderBy('logged_at', 'desc');

        if ($request->filled('cr')) {
            $query->where('cr_number', $request->cr);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('logged_at', $request->date);
        }

        $logs = $query->paginate(20);

        $logs->getCollection()->transform(function ($log) {
            $nextTransition = CRLog::where('cr_number', $log->cr_number)
                ->where('status', '!=', $log->status)
                ->where('logged_at', '<', $log->logged_at)
                ->orderBy('logged_at', 'desc')
                ->first();

            if ($nextTransition) {
                $log->next_status    = $nextTransition->status;
                $log->next_change_at = Carbon::parse($nextTransition->logged_at);
                $log->duration       = $this->formatDuration(
                    Carbon::parse($log->logged_at)->diff($nextTransition->logged_at)
                );
            } else {
                $log->next_status    = null;
                $log->next_change_at = null;
                $log->duration       = null;
            }

            return $log;
        });

        return view('cr-logs', compact('logs'));
    }

    private function formatDuration(\DateInterval $interval)
    {
        $parts = [];

        if ($interval->d > 0) $parts[] = $interval->d . 'd';
        if ($interval->h > 0) $parts[] = $interval->h . 'h';
        if ($interval->i > 0) $parts[] = $interval->i . 'm';
        if ($interval->s > 0 || empty($parts)) $parts[] = $interval->s . 's';

        return implode(' ', $parts);
    }

    // ─────────────────────────────
    // CURRENT STATUS (API)
    // ─────────────────────────────

    public function currentStatus()
    {
        $cr1 = CRLog::where('cr_number', 'CR1')->latest('logged_at')->first();
        $cr2 = CRLog::where('cr_number', 'CR2')->latest('logged_at')->first();

        return response()->json([
            'CR1' => $cr1 ? $cr1->status : 'AVAILABLE',
            'CR2' => $cr2 ? $cr2->status : 'AVAILABLE',
        ]);
    }

    // ─────────────────────────────
    // QR CODES
    // ─────────────────────────────

    public function qrCodes()
    {
        $baseUrl = config('app.url') . '/map';

        $locations = [
            'gate-top'         => ['label' => 'Gate — Top Entrance',      'icon' => '🚪'],
            'gate-bottom'      => ['label' => 'Gate — Bottom Entrance',   'icon' => '🚪'],
            'gate-left'        => ['label' => 'Gate — Left Entrance',     'icon' => '🚪'],
            'gate-right'       => ['label' => 'Gate — Right Entrance',    'icon' => '🚪'],
            'lamp-upper-left'  => ['label' => 'Lamp Post — Upper Left',   'icon' => '💡'],
            'lamp-upper-right' => ['label' => 'Lamp Post — Upper Right',  'icon' => '💡'],
            'lamp-lower-left'  => ['label' => 'Lamp Post — Lower Left',   'icon' => '💡'],
            'lamp-lower-right' => ['label' => 'Lamp Post — Lower Right',  'icon' => '💡'],
        ];

        return view('admin.qr-codes', compact('baseUrl', 'locations'));
    }
}