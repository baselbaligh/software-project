<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\AppException;
use App\Core\Database;
use App\Core\Validator;
use App\Repositories\OwnerFacilityRepo;

class OwnerFacilityService
{
    private OwnerFacilityRepo $repo;

    public function __construct(?OwnerFacilityRepo $repo = null)
    {
        $this->repo = $repo ?? new OwnerFacilityRepo();
    }

    public function list(int $ownerId): array
    {
        return $this->repo->findByOwner($ownerId);
    }

    public function create(int $ownerId, array $input): array
    {
        $clean = Validator::validate($input, [
            'name'        => 'trim|required|string|min:2|max:150',
            'sport'       => 'required|in:Football,Padel,Tennis,Basketball',
            'location'    => 'trim|required|string|max:150',
            'price'       => 'required|numeric|gt:0',
            'description' => 'optional|trim|string',
        ]);

        $amenities = is_array($input['amenities'] ?? null) ? $input['amenities'] : [];

        $id = Database::transaction(function ($pdo) use ($ownerId, $clean, $amenities) {
            $newId = $this->repo->insert($pdo, $ownerId, $clean);
            if (!empty($amenities)) {
                $this->repo->replaceAmenities($pdo, $newId, $amenities);
            }
            return $newId;
        });

        return $this->repo->findByIdAndOwner($id, $ownerId) ?? [];
    }

    public function update(int $id, int $ownerId, array $input): array
    {
        if (!$this->repo->findByIdAndOwner($id, $ownerId)) {
            throw new AppException(404, 'Facility not found');
        }

        $clean = Validator::validate($input, [
            'name'        => 'trim|required|string|min:2|max:150',
            'sport'       => 'required|in:Football,Padel,Tennis,Basketball',
            'location'    => 'trim|required|string|max:150',
            'price'       => 'required|numeric|gt:0',
            'description' => 'optional|trim|string',
        ]);

        $hasAmenities = array_key_exists('amenities', $input) && is_array($input['amenities']);

        Database::transaction(function ($pdo) use ($id, $ownerId, $clean, $input, $hasAmenities) {
            $this->repo->update($pdo, $id, $ownerId, $clean);
            if ($hasAmenities) {
                $this->repo->replaceAmenities($pdo, $id, $input['amenities']);
            }
        });

        return $this->repo->findByIdAndOwner($id, $ownerId) ?? [];
    }

    public function deactivate(int $id, int $ownerId): void
    {
        if (!$this->repo->findByIdAndOwner($id, $ownerId)) {
            throw new AppException(404, 'Facility not found');
        }
        $this->repo->deactivate($id, $ownerId);
    }
}
