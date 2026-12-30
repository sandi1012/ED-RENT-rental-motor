<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MotorcycleController extends Controller
{
    public function index(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'brand_id' => 'nullable|exists:brands,id',
            'category_id' => 'nullable|exists:categories,id',
            'min_price' => 'nullable|numeric|min:0',

            'max_price' => [
                'nullable',
                'numeric',
                'min:0',
                Rule::when(
                    $request->filled('min_price'),
                    ['gte:min_price']
                ),
            ],

            'sort' => 'nullable|in:latest,price_asc,price_desc,name_asc,name_desc',
        ]);

        // Mengambil motor berstatus aktif
        $query = Motorcycle::with(['category', 'brand'])
            ->where('status', 'active');

        // Pencarian nama motor
        if ($request->filled('search')) {
            $query->where(
                'name',
                'like',
                '%' . $validated['search'] . '%'
            );
        }

        // Filter merek
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $validated['brand_id']);
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $validated['category_id']);
        }

        // Filter harga minimum
        if ($request->filled('min_price')) {
            $query->where(
                'price_per_day',
                '>=',
                $validated['min_price']
            );
        }

        // Filter harga maksimum
        if ($request->filled('max_price')) {
            $query->where(
                'price_per_day',
                '<=',
                $validated['max_price']
            );
        }

        // Sorting
        $sort = $validated['sort'] ?? 'latest';

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price_per_day', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('price_per_day', 'desc');
                break;

            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;

            default:
                $query->latest('id');
                break;
        }

        // Pagination
        $motorcycles = $query
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        // Mengambil data merek dan kategori
        $brands = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        // Menampilkan halaman katalog
        return view('motorcycles.index', compact(
            'motorcycles',
            'brands',
            'categories'
        ));
    }

    // Menampilkan halaman detail motor (BARU)
    public function show(Motorcycle $motorcycle)
    {
        abort_unless($motorcycle->status === 'active', 404);

        $motorcycle->load(['category', 'brand']);

        return view('motorcycles.show', compact('motorcycle'));
    }
}