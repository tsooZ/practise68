<?php require __DIR__ . '/../app/init.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]); // GET-парамент
if ($id === false) {
    http_response_code(400);
    exit('Некорректный номер заявки. Ожидается положительное целое число.');
}

$stmt = $pdo->prepare('SELECT id, title, description, room, status, created_at FROM tickets WHERE id = ?'); //выявление ошибки 400 и 404
$stmt->execute([$id]);
$ticket = $stmt->fetch();
if ($ticket === false) {
    http_response_code(404);
    exit('Заявка не найдена.');                                                                              // 17-22 поля заявки 23-31 форма смены статуса
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Карточка заявки</title> 
<link rel="stylesheet" href="style.css"></head><body><main><h1>Карточка заявки</h1>
<h2><?= e($ticket['title']) ?></h2>
<p>Номер: <?= e($ticket['id']) ?>. Кабинет: <?= e($ticket['room']) ?></p>
<p><?= e($ticket['description']) ?></p><p>Создано: <?= e($ticket['created_at']) ?></p>
<p>Статус: <?= e($ticket['status']) ?></p>
<form method="post" action="status.php">                                               
<?= csrf_field() ?><input type="hidden" name="id" value="<?= e($ticket['id']) ?>">
<label>Новый статус <select name="status">
<?php foreach (['new' => 'Новая', 'in_progress' => 'В работе', 'done' => 'Выполнена'] as $value => $label): ?>
<option value="<?= e($value) ?>"<?= $ticket['status'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
</select></label>
<button type="submit">Сохранить статус</button></form>
<a href="index.php">К списку</a></main></body></html>  
