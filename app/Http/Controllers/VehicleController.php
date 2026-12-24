<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vehicle::query();

        if ($request->filled('type') && in_array($request->type, ['motor', 'mobil'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('transmission') && in_array($request->transmission, ['matic', 'manual'])) {
            $query->where('transmission', $request->transmission);
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price_per_day', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price_per_day', 'desc');
                    break;
                case 'popular':
                    $query->orderByDesc('is_featured')->orderByDesc('rating');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->orderByDesc('is_featured')->latest();
        }

        $vehicles = $query->paginate(9)->withQueryString();

        $brands = Vehicle::select('brand')->distinct()->pluck('brand');

        return view('pages.vehicles.index', compact('vehicles', 'brands'));
    }

    public function show(string $slug): View
    {
        $vehicle = Vehicle::where('slug', $slug)->firstOrFail();

        $relatedVehicles = Vehicle::where('type', $vehicle->type)
            ->where('id', '!=', $vehicle->id)
            ->take(3)
            ->get();

        return view('pages.vehicles.show', compact('vehicle', 'relatedVehicles'));
    }
}
