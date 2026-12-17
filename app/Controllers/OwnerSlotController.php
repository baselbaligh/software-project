<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AppException;
use App\Core\Request;
use App\Core\Response;
use App\Services\OwnerSlotService;

class OwnerSlotController
{
    public function index(Request $request): Response
    {
        $id = filter_var($request->param('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            throw new AppException(400, 'Invalid facility id');
        }
        $date = (string) $request->query('date', '');
        $ownerId = (int) $request->user()['id'];
        $slots = (new OwnerSlotService())->getGrid($ownerId, $id, $date);
        return Response::json(['facilityId' => $id, 'date' => $date, 'slots' => $slots]);
    }

    public function toggle(Request $request): Response
    {
        $ownerId = (int) $request->user()['id'];
        $result = (new OwnerSlotService())->toggle($ownerId, $request->body());
        return Response::json($result);
    }
}
