<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\AnalyticsService;

class OwnerStatsController
{
    public function index(Request $request): Response
    {
        $ownerId = (int) $request->user()['id'];
        $stats = (new AnalyticsService())->getStats($ownerId);
        return Response::json($stats);
    }
}
