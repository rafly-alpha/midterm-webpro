<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Dashboard untuk Admin
    public function admin(Request $request)
    {
        $categoryCount = Category::count();
        $menuCount = Menu::count();
        $orderCount = Order::count();
        $userCount = User::where('role', 'customer')->count();

        // Get order chart data based on period
        $period = $request->get('period', '7days');
        $orderChartData = $this->getOrderChartData($period);

        return view('admin.dashboard', compact(
            'categoryCount',
            'menuCount',
            'orderCount',
            'userCount',
            'orderChartData'
        ));
    }

    // Get order chart data for different periods
    private function getOrderChartData($period)
    {
        if ($period === '7days') {
            // Last 7 days with daily data
            $data = Order::whereBetween('created_at', [Carbon::now()->subDays(6), Carbon::now()])
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('COUNT(*) as order_count')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Create array for last 7 days complete
            $last7Days = [];
            $labels = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $dateString = $date->format('Y-m-d');
                $last7Days[$dateString] = 0;
                $labels[] = $date->format('D, M j');
            }

            // Fill existing data
            foreach ($data as $item) {
                $last7Days[$item->date] = $item->order_count;
            }

            return [
                'labels' => $labels,
                'data' => array_values($last7Days),
                'period' => '7days'
            ];

        } else {
            // Last 30 days with weekly data
            $data = Order::whereBetween('created_at', [Carbon::now()->subDays(29), Carbon::now()])
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('COUNT(*) as order_count')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Group by week for better visualization
            $weeklyData = [];
            $labels = [];
            
            for ($i = 3; $i >= 0; $i--) {
                $startDate = Carbon::now()->subWeeks($i+1)->addDay();
                $endDate = Carbon::now()->subWeeks($i);
                $weekLabel = $startDate->format('M j') . ' - ' . $endDate->format('M j');
                
                $weeklyData[$weekLabel] = 0;
                $labels[] = $weekLabel;
            }

            // Fill weekly data
            foreach ($data as $item) {
                $date = Carbon::parse($item->date);
                foreach ($weeklyData as $weekLabel => $value) {
                    $dateRange = explode(' - ', $weekLabel);
                    $start = Carbon::parse($dateRange[0]);
                    $end = Carbon::parse($dateRange[1]);
                    
                    if ($date->between($start, $end)) {
                        $weeklyData[$weekLabel] += $item->order_count;
                    }
                }
            }

            return [
                'labels' => $labels,
                'data' => array_values($weeklyData),
                'period' => '30days'
            ];
        }
    }

    // API endpoint for chart data
    public function getOrderChart(Request $request)
    {
        $period = $request->get('period', '7days');
        $data = $this->getOrderChartData($period);

        return response()->json($data);
    }

    // Dashboard untuk Customer
    public function customer(Request $request)
    {
        // Cek apakah ada order yang sedang aktif (pending)
        $user = Auth::user();
        $activeOrder = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->with('items.menu') // Ganti menjadi 'items'
            ->first();

        $categories = Category::all();
        $menus = Menu::when($request->category, fn($q) => $q->where('category_id', $request->category))
                     ->when($request->search, fn($q) => $q->where('name', 'like', '%'.$request->search.'%'))
                     ->get();

        return view('customer.dashboard', compact('categories', 'menus', 'activeOrder'));
    }
}