<?php require __DIR__ . '/../app/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Для изменения используйте форму в карточке.');
}
require_csrf();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$status = $_POST['status'] ?? null;
$allowedStatuses = ['new', 'in_progress', 'done'];

if ($id === false || !is_string($status) || !in_array($status, $allowedStatuses, true)) {
    http_response_code(400);
    exit('Некорректный номер заявки или статус.');
}

$exists = $pdo->prepare('SELECT 1 FROM tickets WHERE id = ?');
$exists->execute([$id]);
if ($exists->fetchColumn() === false) {
    http_response_code(404);
    exit('Заявка не найдена.');
}

$stmt = $pdo->prepare('UPDATE tickets SET status = ? WHERE id = ?');
$stmt->execute([$status, $id]);

header('Location: ticket.php?id=' . $id);
exit;
