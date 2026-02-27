<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Categories;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Get all categories for the category section
        $categories = Categories::where('is_active', true)->get();

        // Build products query
        $query = Products::where('is_active', true);

        // Filter by category if provided
        if ($request->has('category')) {
            $category = Categories::where('slug', $request->category)->first();
            if ($category) {
                $query->where('categories_id', $category->id);
            }
        }

        // Filter by search term if provided
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // Get products with ordering
        $products = $query
            ->orderBy('in_stock', 'desc') // Show in-stock items first
            ->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Home', compact('products', 'categories'));
    }
}
