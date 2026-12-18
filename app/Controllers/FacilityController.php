<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\FacilityRepo;

class FacilityController
{
    public function index(Request $request): Response
    {
        $repo = new FacilityRepo();
        $facilities = $repo->findAll([
            'sport'    => $request->query('sport', ''),
            'q'        => $request->query('q', ''),
            'maxPrice' => $request->query('maxPrice', 9999),
        ]);

        return Response::json(['facilities' => $facilities]);
    }
}
