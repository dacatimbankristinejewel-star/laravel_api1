<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;

class APIController extends Controller
{
    /**
     * Returns true when the client asked for a relationship with ?include=...
     * Example: /api/v1/restock-requests?include=user -> include('user') is true.
     */
    public function include(string $relationship): bool
    {
        $param = request()->get('include');

        if (! isset($param)) {
            return false;
        }

        // ?include=user,other -> ['user', 'other']
        $includeValues = explode(',', strtolower($param));

        return in_array(strtolower($relationship), $includeValues);
    }
}
