<?php

namespace App\Services;

use App\Models\SparePart;

class SparePartService
{
    public function getSparePartWithRelations($id): SparePart
    {
        return SparePart::with([
                                   'product_group',
                                   'manufacturer',
                                   'equipmentModels',
                                   'images',
                                   'carBrand',
                               ])->findOrFail($id);
    }

    public function getSparePartWithRelationsByGroupId($groupId): SparePart
    {
        return SparePart::where('group_id', $groupId)
            ->with(['manufacturer', 'equipmentModel', 'carBrand'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    }
}
