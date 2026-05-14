<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MedicineController extends Controller
{
    /**
     * Display a listing of medicines.
     */
    public function index(Request $request): View
    {
        $query = Medicine::with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $medicines  = $query->latest()->paginate(15);
        $categories = MedicineCategory::all();

        return view('admin.medicines.index', compact('medicines', 'categories'));
    }

    /**
     * Show the form for creating a new medicine.
     */
    public function create(): View
    {
        $categories = MedicineCategory::all();

        return view('admin.medicines.create', compact('categories'));
    }

    /**
     * Store a newly created medicine.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:medicine_categories,id'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'is_active'   => ['boolean'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('medicines', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        Medicine::create($validated);

        return redirect()->route('admin.medicines.index')
            ->with('success', 'Medicine created successfully.');
    }

    /**
     * Display the specified medicine.
     */
    public function show(Medicine $medicine): View
    {
        $medicine->load('category');

        return view('admin.medicines.show', compact('medicine'));
    }

    /**
     * Show the form for editing a medicine.
     */
    public function edit(Medicine $medicine): View
    {
        $categories = MedicineCategory::all();

        return view('admin.medicines.edit', compact('medicine', 'categories'));
    }

    /**
     * Update the specified medicine.
     */
    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:medicine_categories,id'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'is_active'   => ['boolean'],
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($medicine->image) {
                Storage::disk('public')->delete($medicine->image);
            }
            $validated['image'] = $request->file('image')->store('medicines', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        $medicine->update($validated);

        return redirect()->route('admin.medicines.index')
            ->with('success', 'Medicine updated successfully.');
    }

    /**
     * Remove the specified medicine.
     */
    public function destroy(Medicine $medicine): RedirectResponse
    {
        if ($medicine->image) {
            Storage::disk('public')->delete($medicine->image);
        }

        $medicine->delete();

        return redirect()->route('admin.medicines.index')
            ->with('success', 'Medicine deleted successfully.');
    }
}
