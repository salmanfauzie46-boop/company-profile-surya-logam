<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index', ['products' => Product::orderBy('id')->get()]);
    }

    public function pdf()
    {
        $pdf = Pdf::loadView('admin.reports.pdf', [
            'company' => CompanyProfile::firstOrFail(),
            'products' => Product::orderBy('id')->get(),
            'date' => now('Asia/Jakarta')->format('d-m-Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-produk-'.now('Asia/Jakarta')->format('Y-m-d').'.pdf');
    }
}
