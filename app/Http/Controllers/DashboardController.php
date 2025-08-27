<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
    }

    public function index()
    {
        try {
            $user = Auth::user();
            
            // Dashboard statistics
            $totalVoters = $user->total_voters_count;
            $todayRegistered = $user->today_voters_count;
            $attendedCount = $user->attended_voters_count;

            // Recent activity
            $recentVoters = $user->voters()
                ->latest()
                ->take(5)
                ->get();

            // Monthly registration chart data
            $monthlyData = $user->voters()
                ->select(
                    DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                    DB::raw('COUNT(*) as count')
                )
                ->where('created_at', '>=', now()->subMonths(11))
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            // District wise data
            $districtData = $user->voters()
                ->select('district', DB::raw('COUNT(*) as count'))
                ->groupBy('district')
                ->orderBy('count', 'desc')
                ->take(10)
                ->get();

            return view('dashboard', compact(
                'totalVoters', 
                'todayRegistered', 
                'attendedCount', 
                'recentVoters',
                'monthlyData',
                'districtData'
            ));

        } catch (\Exception $e) {
            return view('dashboard')->with('error', 'Error loading dashboard: ' . $e->getMessage());
        }
    }

    public function getChartData(Request $request)
    {
        try {
            $type = $request->get('type', 'monthly');
            $user = Auth::user();

            switch ($type) {
                case 'monthly':
                    $data = $user->voters()
                        ->select(
                            DB::raw('DATE_FORMAT(created_at, "%b %Y") as label'),
                            DB::raw('COUNT(*) as value')
                        )
                        ->where('created_at', '>=', now()->subMonths(11))
                        ->groupBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
                        ->orderBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
                        ->get();
                    break;

                case 'district':
                    $data = $user->voters()
                        ->select('district as label', DB::raw('COUNT(*) as value'))
                        ->groupBy('district')
                        ->orderBy('value', 'desc')
                        ->take(10)
                        ->get();
                    break;

                case 'state':
                    $data = $user->voters()
                        ->select('state as label', DB::raw('COUNT(*) as value'))
                        ->groupBy('state')
                        ->orderBy('value', 'desc')
                        ->get();
                    break;

                default:
                    $data = collect();
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading chart data: ' . $e->getMessage()
            ], 500);
        }
    }
}
