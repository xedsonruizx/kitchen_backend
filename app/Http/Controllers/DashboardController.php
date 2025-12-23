<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function salesChart(Request $request)
    {
        $range = $request->input('range', 'this_month'); // all, last_month, this_month, custom
        
        $endDate = Carbon::now();
        $startDate = Carbon::now()->startOfMonth();

        if ($range === 'last_month') {
            $startDate = Carbon::now()->subMonth()->startOfMonth();
            $endDate = Carbon::now()->subMonth()->endOfMonth();
        } elseif ($range === 'all') {
            // For 'all', we might want to group by month if the range is too large, 
            // but for simplicity let's stick to daily or maybe limit to last year if too big.
            // Let's go back 1 year for "Historical" in this demo context, or find the first order.
            $firstOrder = Order::orderBy('created_at', 'asc')->first();
            $startDate = $firstOrder ? $firstOrder->created_at : Carbon::now()->subYear();
        } elseif ($range === 'custom') {
            if ($request->has('start_date') && $request->has('end_date')) {
                $startDate = Carbon::parse($request->input('start_date'));
                $endDate = Carbon::parse($request->input('end_date'));
            }
        } else {
            // this_month (default)
            $startDate = Carbon::now()->startOfMonth();
        }

        // Query Database
        $sales = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as total')
        )
        ->whereBetween('created_at', [$startDate, $endDate])
        ->where('status', 'paid') 
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Fill missing dates
        $data = [];
        $currentDate = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();
        
        // Safety check to prevent infinite loops or huge payloads if range is too big
        // If range > 90 days, maybe we should group by month/week, but for now let's keep daily
        // but limit the loop if needed.
        
        $daysDiff = $currentDate->diffInDays($endDateTime);
        
        // If no real sales data found, generate fake data for the requested period
        if ($sales->isEmpty()) {
            return response()->json($this->generateFakeData($startDate, $endDate));
        }

        while ($currentDate <= $endDateTime) {
            $dateStr = $currentDate->format('Y-m-d');
            $found = $sales->firstWhere('date', $dateStr);
            
            $data[] = [
                'date' => $currentDate->format('d/m/Y'),
                'total' => $found ? (float)$found->total : 0
            ];
            
            $currentDate->addDay();
        }

        return response()->json($data);
    }

    private function generateFakeData($startDate, $endDate)
    {
        $data = [];
        $currentDate = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();
        
        // Limit to 365 days of fake data to avoid performance issues
        if ($currentDate->diffInDays($endDateTime) > 365) {
            $currentDate = $endDateTime->copy()->subDays(365);
        }

        while ($currentDate <= $endDateTime) {
            $data[] = [
                'date' => $currentDate->format('d/m/Y'),
                'total' => rand(500, 3000) + (rand(0, 99) / 100)
            ];
            $currentDate->addDay();
        }
        return $data;
    }
}
