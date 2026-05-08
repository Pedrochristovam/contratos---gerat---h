<?php
require_once __DIR__ . '/../database/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    file_put_contents(__DIR__ . '/debug.log', "Received: " . json_encode($input) . "\n", FILE_APPEND);
    
    $type = $input['type'] ?? '';
    $name = $input['name'] ?? 'Sem Nome';
    $content = $input['content'] ?? [];
    $original_id = $input['original_id'] ?? $input['id'] ?? null;
    
    if (empty($type) || empty($content)) {
        echo json_encode(['success' => false, 'message' => 'Campos obrigatórios ausentes.']);
        exit;
    }
    
    try {
        $doc_id = saveDocument($type, $name, $content, $original_id);
        echo json_encode(['success' => true, 'id' => $doc_id]);
    } catch (Exception $e) {
        error_log("Save Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>
