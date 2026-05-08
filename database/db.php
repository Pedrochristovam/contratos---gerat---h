<?php
require_once __DIR__ . '/config.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $db = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}

function saveDocument($type, $name, $content, $original_id = null) {
    global $db;
    
    $contentJson = is_array($content) ? json_encode($content) : $content;
    $timestamp = date('Y-m-d H:i:s');
    $displayDate = date('d/m/Y H:i:s');

    $db->beginTransaction();
    try {
        if ($original_id !== null && $original_id !== '') {
            // Update existing
            $stmt = $db->prepare("UPDATE documents SET custom_name = ?, current_content = ?, updated_at = ? WHERE id = ?");
            $stmt->execute([$name, $contentJson, $timestamp, $original_id]);
            $doc_id = $original_id;
            $label = "Alterado em " . $displayDate;
        } else {
            // New document
            $stmt = $db->prepare("INSERT INTO documents (contract_type, custom_name, current_content, created_at, updated_at) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$type, $name, $contentJson, $timestamp, $timestamp]);
            $doc_id = $db->lastInsertId();
            $label = "Gerado em " . $displayDate;
        }
        
        // Add to history
        $stmt_hist = $db->prepare("INSERT INTO document_history (document_id, version_label, content_snapshot, created_at) VALUES (?, ?, ?, ?)");
        $stmt_hist->execute([$doc_id, $label, $contentJson, $timestamp]);
        
        $db->commit();
        return $doc_id;
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}

function getHistory() {
    global $db;
    try {
        $stmt = $db->query("
            SELECT d.id as doc_id, d.contract_type, d.custom_name, h.version_label, h.created_at as action_date 
            FROM documents d
            JOIN document_history h ON d.id = h.document_id
            ORDER BY h.created_at DESC
        ");
        
        $history = $stmt->fetchAll();
        $formatted = [];
        foreach($history as $item) {
            $formatted[] = [
                'id' => $item['doc_id'],
                'contract_type' => $item['contract_type'],
                'custom_name' => $item['custom_name'],
                'version_label' => $item['version_label'],
                'action_date' => $item['action_date']
            ];
        }
        return $formatted;
    } catch (Exception $e) {
        return [];
    }
}

function getDocument($id) {
    global $db;
    if (!$id) return null;
    
    try {
        $stmt = $db->prepare("SELECT * FROM documents WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (Exception $e) {
        return null;
    }
}
?>
