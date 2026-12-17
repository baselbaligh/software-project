<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AppException;
use App\Core\Request;
use App\Core\Response;
use App\Services\OwnerFacilityService;

class OwnerFacilityController
{
    public function index(Request $request): Response
    {
        $ownerId = (int) $request->user()['id'];
        return Response::json(['facilities' => (new OwnerFacilityService())->list($ownerId)]);
    }

    public function store(Request $request): Response
    {
        $ownerId = (int) $request->user()['id'];
        $facility = (new OwnerFacilityService())->create($ownerId, $request->body());
        return Response::json(['facility' => $facility], 201);
    }

    public function update(Request $request): Response
    {
        $id = filter_var($request->param('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            throw new AppException(400, 'Invalid facility id');
        }
        $ownerId = (int) $request->user()['id'];
        $facility = (new OwnerFacilityService())->update($id, $ownerId, $request->body());
        return Response::json(['facility' => $facility]);
    }

    public function destroy(Request $request): Response
    {
        $id = filter_var($request->param('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            throw new AppException(400, 'Invalid facility id');
        }
        $ownerId = (int) $request->user()['id'];
        (new OwnerFacilityService())->deactivate($id, $ownerId);
        return Response::json(['ok' => true]);
    }
}
