<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\MenuRepo;

class MenuController
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $role = $user['role'] ?? 'guest';
        $rows = (new MenuRepo())->findForRole($role);

        $byId = [];
        foreach ($rows as $r) {
            $id = (int) $r['id'];
            $byId[$id] = [
                'id'        => $id,
                'label'     => $r['label'],
                'page'      => $r['page'],
                'parent_id' => $r['parent_id'] !== null ? (int) $r['parent_id'] : null,
                'children'  => [],
            ];
        }

        $tree = [];
        foreach ($byId as $id => &$item) {
            if ($item['parent_id'] === null) {
                $tree[] = &$item;
            } elseif (isset($byId[$item['parent_id']])) {
                $byId[$item['parent_id']]['children'][] = &$item;
            }
        }
        unset($item);

        $clean = function (array $nodes) use (&$clean): array {
            return array_map(fn($n) => [
                'id'       => $n['id'],
                'label'    => $n['label'],
                'page'     => $n['page'],
                'children' => $clean($n['children']),
            ], $nodes);
        };

        return Response::json(['menu' => $clean($tree)]);
    }
}
