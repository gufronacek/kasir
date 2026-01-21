<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * LAPORAN HARIAN
     */
    public function daily()
    {
        $reports = Transaction::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(id) as total_transaksi'),
                DB::raw('SUM(total) as total_penjualan')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('reports.daily', compact('reports'));
    }

    /**
     * LAPORAN BULANAN
     */
    public function monthly()
    {
        $reports = Transaction::select(
                DB::raw('YEAR(created_at) as tahun'),
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(id) as total_transaksi'),
                DB::raw('SUM(total) as total_penjualan')
            )
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        return view('reports.monthly', compact('reports'));
    }
}
