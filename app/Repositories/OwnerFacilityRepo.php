<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

class OwnerFacilityRepo
{
    public function findByOwner(int $ownerId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'SELECT id, owner_id, name, sport, location, price_per_hour, description, rating, tag, is_active
             FROM facilities WHERE owner_id = ? ORDER BY id DESC'
        );
        $stmt->execute([$ownerId]);
        $rows = $stmt->fetchAll();
        if (empty($rows)) {
            return [];
        }

        $ids = array_map(fn($r) => (int) $r['id'], $rows);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $aStmt = $pdo->prepare(
            "SELECT fa.facility_id, a.name
             FROM facility_amenities fa
             INNER JOIN amenities a ON a.id = fa.amenity_id
             WHERE fa.facility_id IN ({$placeholders})
             ORDER BY a.name ASC"
        );
        $aStmt->execute($ids);
        $amenitiesMap = [];
        foreach ($aStmt->fetchAll() as $a) {
            $amenitiesMap[(int) $a['facility_id']][] = $a['name'];
        }

        return array_map(fn($r) => $this->format($r, $amenitiesMap[(int) $r['id']] ?? []), $rows);
    }

    public function findByIdAndOwner(int $id, int $ownerId): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'SELECT id, owner_id, name, sport, location, price_per_hour, description, rating, tag, is_active
             FROM facilities WHERE id = ? AND owner_id = ?'
        );
        $stmt->execute([$id, $ownerId]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $aStmt = $pdo->prepare(
            'SELECT a.name FROM facility_amenities fa
             INNER JOIN amenities a ON a.id = fa.amenity_id
             WHERE fa.facility_id = ? ORDER BY a.name ASC'
        );
        $aStmt->execute([$id]);
        $amenities = array_column($aStmt->fetchAll(), 'name');
        return $this->format($row, $amenities);
    }

    public function insert(PDO $pdo, int $ownerId, array $data): int
    {
        $stmt = $pdo->prepare(
            "INSERT INTO facilities (owner_id, name, sport, location, price_per_hour, description, rating, tag, is_active)
             VALUES (?, ?, ?, ?, ?, ?, 4.8, 'NEW LISTING', 1)"
        );
        $stmt->execute([
            $ownerId,
            $data['name'],
            $data['sport'],
            $data['location'],
            $data['price'],
            $data['description'] ?? '',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function update(PDO $pdo, int $id, int $ownerId, array $data): bool
    {
        $stmt = $pdo->prepare(
            'UPDATE facilities SET name = ?, sport = ?, location = ?, price_per_hour = ?, description = ?
             WHERE id = ? AND owner_id = ?'
        );
        $stmt->execute([
            $data['name'],
            $data['sport'],
            $data['location'],
            $data['price'],
            $data['description'] ?? '',
            $id,
            $ownerId,
        ]);
        return $stmt->rowCount() >= 0;
    }

    public function replaceAmenities(PDO $pdo, int $facilityId, array $amenityNames): void
    {
        $pdo->prepare('DELETE FROM facility_amenities WHERE facility_id = ?')->execute([$facilityId]);

        $findStmt = $pdo->prepare('SELECT id FROM amenities WHERE LOWER(name) = LOWER(?)');
        $insAmenity = $pdo->prepare('INSERT INTO amenities (name) VALUES (?)');
        $linkStmt = $pdo->prepare('INSERT IGNORE INTO facility_amenities (facility_id, amenity_id) VALUES (?, ?)');

        $seen = [];
        foreach ($amenityNames as $raw) {
            $name = trim((string) $raw);
            if ($name === '' || isset($seen[strtolower($name)])) {
                continue;
            }
            $seen[strtolower($name)] = true;
            $findStmt->execute([$name]);
            $existing = $findStmt->fetch();
            if ($existing) {
                $amenityId = (int) $existing['id'];
            } else {
                $insAmenity->execute([$name]);
                $amenityId = (int) $pdo->lastInsertId();
            }
            $linkStmt->execute([$facilityId, $amenityId]);
        }
    }

    public function deactivate(int $id, int $ownerId): bool
    {
        $stmt = Database::pdo()->prepare('UPDATE facilities SET is_active = 0 WHERE id = ? AND owner_id = ?');
        $stmt->execute([$id, $ownerId]);
        return $stmt->rowCount() > 0;
    }

    private function format(array $r, array $amenities): array
    {
        return [
            'id'          => (int) $r['id'],
            'name'        => $r['name'],
            'sport'       => $r['sport'],
            'location'    => $r['location'],
            'price'       => (float) $r['price_per_hour'],
            'description' => $r['description'] ?? '',
            'amenities'   => $amenities,
            'rating'      => (float) $r['rating'],
            'tag'         => $r['tag'] ?? 'AVAILABLE',
            'isActive'    => (bool) $r['is_active'],
        ];
    }
}
