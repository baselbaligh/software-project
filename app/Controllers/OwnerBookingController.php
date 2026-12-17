<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\OwnerBookingRepo;

class OwnerBookingController
{
    public function index(Request $request): Response
    {
        $ownerId = (int) $request->user()['id'];
        $status = (string) $request->query('status', '');
        $facRaw = $request->query('facilityId');
        $facilityId = $facRaw !== null && $facRaw !== '' ? (int) $facRaw : null;

        $bookings = (new OwnerBookingRepo())->findForOwner($ownerId, $status, $facilityId);
        return Response::json(['bookings' => $bookings]);
    }
}
