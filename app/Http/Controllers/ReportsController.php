<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        // Default to last 30 days if no date range specified
        $dateRange = $request->get('date_range', 30);
        $startDate = Carbon::now()->subDays($dateRange);
        $endDate = Carbon::now();

        // Previous period for comparison
        $prevStartDate = Carbon::now()->subDays($dateRange * 2);
        $prevEndDate = $startDate->copy()->subDay();

        // Total Revenue
        $totalRevenue = DB::table('orders')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_price');

        $prevRevenue = DB::table('orders')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$prevStartDate, $prevEndDate])
            ->sum('total_price');

        $revenueGrowth = $prevRevenue > 0 ? (($totalRevenue - $prevRevenue) / $prevRevenue) * 100 : 0;

        // Total Orders
        $totalOrders = DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $prevOrders = DB::table('orders')
            ->whereBetween('created_at', [$prevStartDate, $prevEndDate])
            ->count();

        $orderGrowth = $prevOrders > 0 ? (($totalOrders - $prevOrders) / $prevOrders) * 100 : 0;

        // New Customers
        $newCustomers = DB::table('users')
            ->where('role', 'customer')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $prevCustomers = DB::table('users')
            ->where('role', 'customer')
            ->whereBetween('created_at', [$prevStartDate, $prevEndDate])
            ->count();

        $customerGrowth = $prevCustomers > 0 ? (($newCustomers - $prevCustomers) / $prevCustomers) * 100 : 0;

        // Average Order Value
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        $prevAOV = $prevOrders > 0 ? $prevRevenue / $prevOrders : 0;
        $aovGrowth = $prevAOV > 0 ? (($averageOrderValue - $prevAOV) / $prevAOV) * 100 : 0;

        // Revenue Chart Data (Last 7 days)
        // Revenue Chart Data (Last 7 days dengan data harian)
        $revenueChartData = DB::table('orders')
            ->where('status', 'completed')
            ->whereBetween('created_at', [Carbon::now()->subDays(6), Carbon::now()]) // 7 hari termasuk hari ini
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COALESCE(SUM(total_price), 0) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Buat array untuk 7 hari terakhir lengkap (termasuk hari tanpa order)
        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $last7Days[Carbon::now()->subDays($i)->format('Y-m-d')] = 0;
        }

        // Isi data yang ada
        foreach ($revenueChartData as $data) {
            $last7Days[$data->date] = $data->revenue;
        }

        $revenueChart = [
            'labels' => array_map(function($date) {
                return Carbon::parse($date)->format('D, M j');
            }, array_keys($last7Days)),
            'data' => array_values($last7Days)
        ];

        // Monthly Revenue Data (12 bulan terakhir)
        $monthlyRevenueData = DB::table('orders')
            ->where('status', 'completed')
            ->whereBetween('created_at', [Carbon::now()->subMonths(11), Carbon::now()])
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COALESCE(SUM(total_price), 0) as revenue')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Buat array untuk 12 bulan terakhir lengkap
        $last12Months = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $last12Months[$date->format('M Y')] = 0;
        }

        // Isi data yang ada
        foreach ($monthlyRevenueData as $data) {
            $date = Carbon::create($data->year, $data->month, 1);
            $last12Months[$date->format('M Y')] = $data->revenue;
        }

        $monthlyRevenueChart = [
            'labels' => array_keys($last12Months),
            'data' => array_values($last12Months)
        ];

        // Category Distribution
        $categoryDistributionData = DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'categories.name as category_name',
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('categories.id', 'categories.name')
            ->get();

        $categoryDistribution = [
            'labels' => $categoryDistributionData->pluck('category_name'),
            'data' => $categoryDistributionData->pluck('order_count')
        ];

        // Top Performing Menu Items
        $topMenuItems = DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'menus.name as menu_name',
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('menus.id', 'menus.name', 'categories.name')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get();

        // Recent Orders
        $recentOrders = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'orders.id',
                'orders.total_price',
                'orders.status',
                'orders.created_at',
                'users.name as user_name'
            )
            ->orderByDesc('orders.created_at')
            ->limit(10)
            ->get();
        
        // Time Distribution Data (Peak Hours)
        $timeDistributionData = DB::table('orders')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total_price) as total_revenue')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // Group by time periods dengan data real
        $timeDistribution = [
            'labels' => ['Morning (6AM-12PM)', 'Afternoon (12PM-6PM)', 'Evening (6PM-12AM)', 'Night (12AM-6AM)'],
            'order_data' => [0, 0, 0, 0],
            'revenue_data' => [0, 0, 0, 0]
        ];

        foreach ($timeDistributionData as $data) {
            if ($data->hour >= 6 && $data->hour < 12) {
                $timeDistribution['order_data'][0] += $data->order_count;
                $timeDistribution['revenue_data'][0] += $data->total_revenue;
            } elseif ($data->hour >= 12 && $data->hour < 18) {
                $timeDistribution['order_data'][1] += $data->order_count;
                $timeDistribution['revenue_data'][1] += $data->total_revenue;
            } elseif ($data->hour >= 18 && $data->hour < 24) {
                $timeDistribution['order_data'][2] += $data->order_count;
                $timeDistribution['revenue_data'][2] += $data->total_revenue;
            } else {
                $timeDistribution['order_data'][3] += $data->order_count;
                $timeDistribution['revenue_data'][3] += $data->total_revenue;
            }
        }

        // Categories for filter
        $categories = DB::table('categories')->get();

        return view('admin.reports', compact(
            'totalRevenue',
            'revenueGrowth',
            'totalOrders',
            'orderGrowth',
            'newCustomers',
            'customerGrowth',
            'averageOrderValue',
            'aovGrowth',
            'revenueChart',
            'monthlyRevenueChart',
            'categoryDistribution',
            'topMenuItems',
            'recentOrders',
            'categories',
            'timeDistribution'
        ));

    }
}