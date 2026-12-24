<?php

namespace App\Http\Controllers;

use App\Models\RentalFaq;
use App\Models\RentalPolicy;
use Illuminate\View\View;

class RentalInfoController extends Controller
{
    public function index(): View
    {
        $policies = RentalPolicy::active()->get();
        $persyaratan = $policies->where('type', 'persyaratan');
        $prosedur = $policies->where('type', 'prosedur');
        $fasilitas = $policies->where('type', 'fasilitas');
        $keunggulan = $policies->where('type', 'keunggulan');

        $faqs = RentalFaq::active()->get()->groupBy('category');

        return view('pages.info', compact(
            'policies',
            'persyaratan',
            'prosedur',
            'fasilitas',
            'keunggulan',
            'faqs'
        ));
    }
}
