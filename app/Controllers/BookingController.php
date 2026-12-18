<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\BookingService;

class BookingController
{
    public function store(Request $request): Response
    {
        $user = $request->user();
        $booking = (new BookingService())->create((int) $user['id'], $request->body());
        return Response::json(['booking' => $booking], 201);
    }

    public function show(Request $request): Response
    {
        $user = $request->user();
        $reference = (string) $request->param('reference', '');
        $booking = (new BookingService())->getByReference($reference, (int) $user['id']);
        return Response::json(['booking' => $booking]);
    }
}
