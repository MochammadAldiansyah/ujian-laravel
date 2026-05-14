<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PharmacyController extends Controller
{
    /**
     * Browse available medicines.
     */
    public function index(Request $request): View
    {
        $query = Medicine::active()->with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $medicines  = $query->latest()->paginate(12);
        $categories = MedicineCategory::withCount(['medicines' => fn ($q) => $q->active()])->get();

        return view('patient.pharmacy.index', compact('medicines', 'categories'));
    }

    /**
     * Display medicine detail.
     */
    public function show(Medicine $medicine): View
    {
        abort_if(! $medicine->is_active, 404);

        $medicine->load('category');

        $relatedMedicines = Medicine::active()
            ->where('category_id', $medicine->category_id)
            ->where('id', '!=', $medicine->id)
            ->limit(4)
            ->get();

        return view('patient.pharmacy.show', compact('medicine', 'relatedMedicines'));
    }
}
