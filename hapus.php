<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
try {
    $db = new Database();
    if ($id > 0) $db->deleteArtikel($id);
} catch (Throwable $e) {
    error_log($e->getMessage());
}
header('Location: ' . $baseUrl . '/artikel/index');
exit;
