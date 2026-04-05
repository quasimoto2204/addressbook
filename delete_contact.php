<?php
require __DIR__ . '/core/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$stmt = $db->prepare('DELETE FROM contacts WHERE id = ?');
$stmt->execute([$id]);
redirect('/contacts.php');
