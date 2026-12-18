<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

class FacilityRepo
{
    public function findAll(array $filters = []): array
    {
        $pdo = Database::pdo();
        $sql = 'SELECT id, owner_id, name, sport, location, price_per_hour, description, rating, tag, is_active
                FROM facilities WHERE is_active = 1';
        $params = [];

        $sport = $filters['sport'] ?? '';
        if ($sport !== '' && $sport !== 'All') {
            $sql .= ' AND sport = ?';
            $params[] = $sport;
        }

        if (isset($filters['maxPrice']) && is_numeric($filters['maxPrice']) && (float) $filters['maxPrice'] < 9999) {
            $sql .= ' AND price_per_hour <= ?';
            $params[] = (float) $filters['maxPrice'];
        }

        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            $like = '%' . $q . '%';
            $sql .= ' AND (name LIKE ? OR location LIKE ? OR sport LIKE ?)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= ' ORDER BY rating DESC, name ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        if (empty($rows)) {
            return [];
        }

        $ids = array_map(fn($r) => (int) $r['id'], $rows);
        $amenitiesMap = $this->loadAmenitiesForFacilities($pdo, $ids);

        return array_map(fn($r) => $this->formatFacility($r, $amenitiesMap[(int) $r['id']] ?? []), $rows);
    }

    public function findById(int $id): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'SELECT id, owner_id, name, sport, location, price_per_hour, description, rating, tag, is_active
             FROM facilities WHERE id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        $amenitiesMap = $this->loadAmenitiesForFacilities($pdo, [(int) $row['id']]);
        return $this->formatFacility($row, $amenitiesMap[(int) $row['id']] ?? []);
    }

    private function loadAmenitiesForFacilities(PDO $pdo, array $ids): array
    {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare(
            "SELECT fa.facility_id, a.name
             FROM facility_amenities fa
             INNER JOIN amenities a ON a.id = fa.amenity_id
             WHERE fa.facility_id IN ({$placeholders})
             ORDER BY a.name ASC"
        );
        $stmt->execute($ids);
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int) $row['facility_id']][] = $row['name'];
        }
        return $map;
    }

    private function formatFacility(array $row, array $amenities): array
    {
        return [
            'id'          => (int) $row['id'],
            'ownerId'     => (int) $row['owner_id'],
            'name'        => $row['name'],
            'sport'       => $row['sport'],
            'location'    => $row['location'],
            'price'       => (float) $row['price_per_hour'],
            'description' => $row['description'] ?? '',
            'amenities'   => $amenities,
            'rating'      => (float) $row['rating'],
            'tag'         => $row['tag'] ?? 'AVAILABLE',
            'isActive'    => (bool) $row['is_active'],
        ];
    }
}
