<?php

namespace App\Http\Controllers;

use App\Models\PriceCategory;
use Illuminate\View\View;

class PriceController extends Controller
{
    public function index(): View
    {
        $categories = PriceCategory::active()
            ->ordered()
            ->with(['activeItems'])
            ->get()
            ->filter(fn ($cat) => $cat->activeItems->isNotEmpty());

        return view('public.prices', compact('categories'));
    }
}
