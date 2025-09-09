<?php

$start = microtime(true);
require_once __DIR__ . '/../src/Database.php';


header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = Database::pdo();

    $sql = 'SELECT categories_id AS id, parent_id FROM categories';
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $children = [];
    foreach ($rows as $row) {
        $id = $row['id'];

        $parent = $row['parent_id'];

        if (!isset($children[$parent])) {
            $children[$parent] = [];
        }
        $children[$parent][] = $id;
    }

    function buildTree($parent, $children)
    {
        $result = [];

        if (!isset($children[$parent])) {
            return $result;
        }

        foreach ($children[$parent] as $childId) {
            if (isset($children[$childId]) && !empty($children[$childId])) {
                $subTree = buildTree($childId, $children);
                if (!empty($subTree)) {
                    $result[$childId] = $subTree;
                } else {
                    $result[$childId] = $childId;
                }
            } else {
                $result[$childId] = $childId;
            }
        }

        return $result;
    }

    $tree = buildTree(0, $children);

    $elapsedMs = round((microtime(true) - $start) * 1000);
    header('X-Elapsed: ' . $elapsedMs . 'ms');

    echo json_encode($tree, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'db_or_runtime_error',
        'message' => $e->getMessage()
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
