<?php

namespace App\Http\Controllers;

use App\Models\ProductGroup;
use App\Models\SparePart;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $productGroups = ProductGroup::all();
        $spareParts = SparePart::all();
        return view('main', compact('productGroups', 'spareParts'));
    }

    public function search(Request $request)
    {
        $q = trim($request->get('q', ''));

        $sparePartsQuery = SparePart::query();

        if ($q !== '') {
            $sparePartsQuery->where(function ($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%")
                    ->orWhere('part_number', 'LIKE', "%{$q}%")
                    ->orWhereHas('manufacturer', function ($q2) use ($q) {
                        $q2->where('name', 'LIKE', "%{$q}%");
                    });
            });
        }

        $spareParts = $sparePartsQuery
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('main.search', compact('spareParts', 'q'));
    }


}
