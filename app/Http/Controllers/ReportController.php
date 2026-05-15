<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request){
        $sizes = Product::select('size')->distinct()->get();
        $categories = Product::select('category')->distinct()->get();
        $avaiable = Product::select('available')->distinct()->get();
        
        $query = Product::query();
        
        if($request->filled('size_filter')){
            $query->where('size', $request->size_filter);
        }

        if($request->filled('category_filter')){
            $query->where('category', $request->category_filter);
        }

        if($request->filled('available_filter')){
            // if($request->category_filter == 0){
            //     $query->where('avaiable', false);
            // }
            // elseif($request->category_filter == 1){
            //     $query->where('avaiable', 1);
            // }
        }


        $products = $query->get();
        return view('reports.index', compact('products', 'sizes', 'categories', 'avaiable'));
    }
    public function exportPdf(Request $request){
        $sizes = Product::select('size')->distinct()->get();
        $categories = Product::select('category')->distinct()->get();
        $avaiable = Product::select('available')->distinct()->get();
        
        $query = Product::query();
        
        if($request->filled('size_filter')){
            $query->where('size', $request->size_filter);
        }

        if($request->filled('category_filter')){
            $query->where('category', $request->category_filter);
        }

        if($request->filled('available_filter')){
            // if($request->category_filter == 0){
            //     $query->where('avaiable', false);
            // }
            // elseif($request->category_filter == 1){
            //     $query->where('avaiable', 1);
            // }
        }
        $products = $query->get();

        $pdf = Pdf::loadView('reports.pdf', compact('products', 'sizes', 'categories', 'avaiable'));
        return $pdf->download('reports-Clothing.pdf');
    }
}
