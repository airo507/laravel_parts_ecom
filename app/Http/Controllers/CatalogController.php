<?php

namespace App\Http\Controllers;

use App\Models\ProductGroup;
use App\Services\SparePartService;

class CatalogController extends Controller
{
    public function card($id, SparePartService $service)
    {
        $sparePart = $service->getSparePartWithRelations($id);

        return view('catalog.card', compact('sparePart'));
    }

    public function index()
    {
        $productGroups = ProductGroup::all();
        return view('catalog.index', compact('productGroups'));
    }

    public function group(ProductGroup $group)
    {
        $spareParts = $group->spareParts()
            ->with(['manufacturer', 'equipmentModels', 'carBrand'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('catalog.group', compact('spareParts', 'group'));
    }
}
