<?php require __DIR__ . '/../app/init.php';
$errors = [];
$values = ['title' => '', 'description' => '', 'room' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $fields = [
        'title' => ['label' => 'Тема', 'min' => 1, 'max' => 80],
        'description' => ['label' => 'Описание', 'min' => 1, 'max' => 1000],
        'room' => ['label' => 'Кабинет', 'min' => 1, 'max' => 20],
    ];

    foreach ($fields as $name => $rules) {
        $raw = $_POST[$name] ?? null;
        if (!is_string($raw)) {
            $errors[] = 'Поле «' . $rules['label'] . '» должно быть строкой.';
            continue;
        }

        $value = trim($raw);
        $values[$name] = $value;

        $length = text_length($value);
        if ($length < $rules['min'] || $length > $rules['max']) {
            $errors[] = 'Поле «' . $rules['label'] . '» должно содержать от '
                . $rules['min'] . ' до ' . $rules['max'] . ' символов.';
        }
    }

    if ($errors === []) {
        $stmt = $pdo->prepare('INSERT INTO tickets (title, description, room) VALUES (?, ?, ?)');
        $stmt->execute([$values['title'], $values['description'], $values['room']]);

        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Создать заявку</title>
<link rel="stylesheet" href="style.css"></head><body><main><h1>Создать заявку</h1>
<p>Опишите неисправность — заявка появится в общем списке.</p>
<?php foreach ($errors as $error): ?><p role="alert"><?= e($error) ?></p><?php endforeach; ?>
<form method="post">
<?= csrf_field() ?>
<label>Тема <input name="title" maxlength="80" required value="<?= e($values['title']) ?>"></label>
<label>Кабинет <input name="room" maxlength="20" required value="<?= e($values['room']) ?>"></label>
<label>Описание <textarea name="description" maxlength="1000" required><?= e($values['description']) ?></textarea></label>
<button type="submit">Создать</button></form><a href="index.php">К списку</a></main></body></html>
