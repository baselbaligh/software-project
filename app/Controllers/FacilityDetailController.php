<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AppException;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\FacilityRepo;
use App\Services\AvailabilityService;

class FacilityDetailController
{
    public function show(Request $request): Response
    {
        $id = filter_var($request->param('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            throw new AppException(400, 'Invalid facility id');
        }

        $facility = (new FacilityRepo())->findById($id);
        if (!$facility || !$facility['isActive']) {
            throw new AppException(404, 'Facility not found');
        }

        return Response::json($facility);
    }

    public function availability(Request $request): Response
    {
        $id = filter_var($request->param('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            throw new AppException(400, 'Invalid facility id');
        }

        $date = (string) $request->query('date', '');
        $slots = (new AvailabilityService())->getAvailability($id, $date);

        return Response::json([
            'facilityId' => $id,
            'date'       => $date,
            'slots'      => $slots,
        ]);
    }
}
