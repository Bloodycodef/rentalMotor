<?php

namespace App\Http\Controllers;

use App\Models\RentalFaq;
use App\Models\RentalPolicy;
use App\Models\Testimonial;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $featuredMotors = Vehicle::motor()
            ->available()
            ->orderByDesc('is_featured')
            ->orderBy('price_per_day')
            ->take(6)
            ->get();

        $featuredMobils = Vehicle::mobil()
            ->available()
            ->orderByDesc('is_featured')
            ->orderBy('price_per_day')
            ->take(6)
            ->get();

        $policies = RentalPolicy::active()->get()->groupBy('type');
        $faqs = RentalFaq::active()->get()->groupBy('category');
        $testimonials = Testimonial::published()->take(6)->get();

        $stats = [
            'total_units' => Vehicle::count(),
            'total_customers' => 1500,
            'rating' => 4.9,
            'reviews_count' => 420,
        ];

        return view('pages.home', compact(
            'featuredMotors',
            'featuredMobils',
            'policies',
            'faqs',
            'testimonials',
            'stats'
        ));
    }
}
