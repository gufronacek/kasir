<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $month = Carbon::now()->month;
        $year  = Carbon::now()->year;

        // ===============================
        // KARTU RINGKASAN
        // ===============================
        $totalToday = DB::table('transactions')
            ->whereDate('created_at', $today)
            ->sum('total');

        $totalMonth = DB::table('transactions')
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->sum('total');

        $transactionsToday = DB::table('transactions')
            ->whereDate('created_at', $today)
            ->count();

        $totalProducts = DB::table('products')->count();

        // ===============================
        // DATA GRAFIK 7 HARI TERAKHIR
        // ===============================
        $sales = DB::table('transactions')
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total) as total_penjualan')
            )
            ->whereDate('created_at', '>=', Carbon::now()->subDays(6))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $labels = [];
        $data = [];

        foreach ($sales as $row) {
            $labels[] = Carbon::parse($row->tanggal)->format('d M');
            $data[]   = $row->total_penjualan;
        }

        return view('dashboard', compact(
            'totalToday',
            'totalMonth',
            'transactionsToday',
            'totalProducts',
            'labels',
            'data'
        ));
    }
}
