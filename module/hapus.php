<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<section class="panel"><h2>Metode tidak diizinkan</h2></section>';
    return;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    try { $db = new Database(); $db->deleteArticle($id); }
    catch (Throwable $e) { error_log($e->getMessage()); }
}
header('Location: artikel/index');
exit;
