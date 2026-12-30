<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motorcycle;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class MotorcycleController extends Controller
{
    public function index()
    {
        $motorcycles = Motorcycle::with(['category', 'brand'])
            ->latest('id')
            ->paginate(10);

        return view('admin.motorcycles.index', compact('motorcycles'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.motorcycles.create', compact(
            'categories',
            'brands'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:100',
            'plate_number' => 'required|string|max:20|unique:motorcycles,plate_number',
            'price_per_day' => 'required|numeric|min:1|max:9999999999.99',
            'tank_capacity' => 'required|numeric|min:0.01|max:999.99',
            'description' => 'required|string|max:5000',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,maintenance,inactive',
        ]);

        $path = $request->file('image')
            ->store('motorcycles', 'public');

        if (!$path) {
            return back()->withInput()->withErrors([
                'image' => 'Foto motor gagal disimpan.',
            ]);
        }

        $validated['image'] = $path;

        try {
            Motorcycle::create($validated);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);

            throw $e;
        }

        return redirect()
            ->route('admin.motorcycles.index')
            ->with('success', 'Motor berhasil ditambahkan.');
    }
    public function edit(Motorcycle $motorcycle)
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.motorcycles.edit', compact(
            'motorcycle',
            'categories',
            'brands'
        ));
    }

    public function update(Request $request, Motorcycle $motorcycle)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:100',

            'plate_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('motorcycles', 'plate_number')
                    ->ignore($motorcycle->id),
            ],

            'price_per_day' => 'required|numeric|min:1|max:9999999999.99',
            'tank_capacity' => 'required|numeric|min:0.01|max:999.99',
            'description' => 'required|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,maintenance,inactive',
        ]);

        $oldImage = $motorcycle->image;
        $newImage = null;

        unset($validated['image']);

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('motorcycles', 'public');

            if (!$newImage) {
                return back()->withInput()->withErrors([
                    'image' => 'Foto motor gagal disimpan.',
                ]);
            }

            $validated['image'] = $newImage;
        }

        try {
            $motorcycle->update($validated);
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($newImage && $oldImage && $oldImage !== $newImage) {
            $isUsed = Motorcycle::withTrashed()
                ->where('image', $oldImage)
                ->exists();

            if (!$isUsed) {
                Storage::disk('public')->delete($oldImage);
            }
        }

    return redirect()
        ->route('admin.motorcycles.index')
        ->with('success', 'Motor berhasil diperbarui.');
    }
    public function destroy(Motorcycle $motorcycle)
    {
        $deleted = DB::transaction(function () use ($motorcycle) {

            $motorcycle = Motorcycle::lockForUpdate()
                ->findOrFail($motorcycle->id);

            $hasActiveBooking = $motorcycle->bookings()
                ->where(function ($query) {
                    $query->whereIn('status', [
                        'awaiting_pickup',
                        'ongoing',
                    ])
                    ->orWhere(function ($query) {
                        $query->where('status', 'pending_payment')
                            ->where('reserved_until', '>', now());
                    });
                })
                ->exists();

            if ($hasActiveBooking) {
                return false;
            }

            return $motorcycle->delete();
        });

        if (!$deleted) {
            return redirect()
                ->route('admin.motorcycles.index')
                ->with('error', 'Motor tidak dapat dihapus karena masih memiliki booking aktif.');
        }

        return redirect()
            ->route('admin.motorcycles.index')
            ->with('success', 'Motor berhasil dihapus.');
    }
}