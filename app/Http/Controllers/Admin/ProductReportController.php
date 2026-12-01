<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductReportController extends Controller
{
    public function __invoke()
    {
        $products = Product::orderBy('category')->orderBy('name')->get();
        return Pdf::loadView('admin.reports.products', compact('products'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-produk-dinamikon-'.now()->format('Ymd').'.pdf');
    }
}
