<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use RuntimeException;

class MaterialPurchaseRequestImageStorage
{
    public function store(?UploadedFile $image): ?string
    {
        if ($image === null) {
            return null;
        }

        $path = $image->store('material-purchase-requests', 'public');

        if ($path === false) {
            throw new RuntimeException('Unable to store the material purchase request image.');
        }

        return $path;
    }
}
