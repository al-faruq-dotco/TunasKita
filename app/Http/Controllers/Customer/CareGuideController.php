<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CareGuide;
use App\Models\GuideCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareGuideController extends Controller
{
    /**
     * Menampilkan panduan perawatan dengan pencarian dan filter.
     */
    public function index(Request $request): View
{
    $guides = CareGuide::with('category:id,name')
        ->when($request->filled('q'), function ($query) use ($request) {
            $query->where('title', 'like', '%' . $request->q . '%');
        })
        ->when($request->filled('category'), function ($query) use ($request) {
            $query->where('guide_category_id', $request->category);
        })
        ->latest('id')
        ->paginate(9)
        ->withQueryString();

    $categories = GuideCategory::orderBy('name')->get(['id', 'name']);

    return view('customer.care-guides.index', compact('guides', 'categories'));
}

    /**
     * Menampilkan detail panduan perawatan.
     */
    public function show(CareGuide $careGuide): View
    {
        $careGuide->load(['category:id,name', 'author:id,name']);

        return view('customer.care-guides.show', compact('careGuide'));
    }
}