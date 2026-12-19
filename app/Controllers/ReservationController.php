<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AppException;
use App\Core\Request;
use App\Core\Response;
use App\Services\ReservationService;

class ReservationController
{
    public function mine(Request $request): Response
    {
        $user = $request->user();
        $status = (string) $request->query('status', 'All');
        $bookings = (new ReservationService())->listMine((int) $user['id'], $status);
        return Response::json(['bookings' => $bookings]);
    }

    public function cancel(Request $request): Response
    {
        $id = filter_var($request->param('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            throw new AppException(400, 'Invalid reservation id');
        }
        $user = $request->user();
        $booking = (new ReservationService())->cancel($id, (int) $user['id']);
        return Response::json(['booking' => $booking]);
    }
}
