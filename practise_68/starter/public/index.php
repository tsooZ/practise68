<?php require __DIR__ . '/../app/init.php';

$statusLabels = [
    'new' => 'Новая',
    'in_progress' => 'В работе', // создание массивов статусов
    'done' => 'Выполнена',
];

$statusFilter = $_GET['status'] ?? ''; // получение фильтра из адресной строки
if (!is_string($statusFilter)) {
    http_response_code(400);
    exit('Параметр status должен быть строкой.');
} // проверка типа данных 
if ($statusFilter !== '' && !array_key_exists($statusFilter, $statusLabels)) {
    http_response_code(400);
    exit('Неизвестный статус. Допустимые значения: new, in_progress, done.');
}

if ($statusFilter === '') { //  получение заявок из базы данных
    $tickets = $pdo->query('SELECT id, title, room, status FROM tickets ORDER BY id DESC')->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT id, title, room, status FROM tickets WHERE status = :status ORDER BY id DESC');
    $stmt->execute(['status' => $statusFilter]);
    $tickets = $stmt->fetchAll();
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Заявки кабинета</title>
<link rel="stylesheet" href="style.css"></head><body><main>
<h1>Заявки кабинета</h1><nav><a href="index.php">Список</a> <a href="create.php">Создать заявку</a></nav>
<p>Все заявки о неисправностях в кабинетах. Новые записи показываются первыми.</p> 
<form method="get" action="index.php" class="filters">  // создание формы фильтрации
<label>Статус <select name="status">
<option value="">Все статусы</option>
<?php foreach ($statusLabels as $value => $label): ?>
<option value="<?= e($value) ?>"<?= $statusFilter === $value ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
</select></label>
<button type="submit">Показать</button>
</form>
<table><thead><tr><th>Номер</th><th>Тема</th><th>Кабинет</th><th>Статус</th></tr></thead><tbody>
<?php if ($tickets === []): ?>
<tr><td colspan="4"><?= $statusFilter === '' ? 'Заявок пока нет.' : 'Заявок с выбранным статусом нет.' ?></td></tr>
<?php else: ?>
<?php foreach ($tickets as $ticket): ?>
<tr><td><?= e($ticket['id']) ?></td>
<td><a href="ticket.php?id=<?= e($ticket['id']) ?>"><?= e($ticket['title']) ?></a></td>
<td><?= e($ticket['room']) ?></td><td><?= e($ticket['status']) ?></td></tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody></table></main></body></html>
