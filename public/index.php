<?php
$options = ['C++', 'PHP', 'Java'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $choice = $_POST['language'] ?? null;
    if (!in_array($choice, $options, true)) {
        $error = 'Оберіть одну мову зі списку.';
        http_response_code(422);
    } else {
        $entry = $choice . PHP_EOL;
        $written = @file_put_contents(__DIR__ . '/votes.txt', $entry, FILE_APPEND | LOCK_EX);
        if ($written === strlen($entry)) {
            header('Location: results.php', true, 303);
            exit;
        }
        $error = 'Не вдалося записати голос. Перевірте доступ до файлу результатів.';
        http_response_code(500);
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Голосування</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; padding: 6vh 5vw; background: #f3f1ea; color: #172e32;
      font: 17px/1.5 system-ui, sans-serif; }
    main { max-width: 640px; margin: auto; background: #fffefa;
      border-top: 6px solid #26625a; padding: clamp(20px,5vw,48px); }
    h1 { margin: .35em 0 .55em; font: bold clamp(2rem,5vw,3.1rem)/1.08 Georgia,serif; }
    small { color: #455854; }
    fieldset { margin: 1rem 0; padding: .75rem 1rem; border: 1px solid #a5b5ac; }
    label { display: block; padding: .4rem 0; }
    input, button { font: inherit; }
    input:not([type=radio]) { display: block; width: 100%; padding: .6rem; }
    button { background: #20564e; color: white; padding: .65rem 1rem;
      border: 0; border-radius: 4px; cursor: pointer; margin-block: .6rem; }
    a { color: #15554d; text-underline-offset: 3px; }
    :focus-visible { outline: 3px solid #ae501a; outline-offset: 2px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #bdcbc3; }
    .error { color: #912b23; } .success { color: #185640; font-weight: bold; }
  </style>
</head>
<body>
<main>
  <small>Основи PHP · Лабораторна №4 · Варіант 2</small>
  <h1>Голосування</h1>
  <form method="post">
    <fieldset>
      <legend>Яка ваша улюблена мова програмування?</legend>
      <?php foreach ($options as $language): ?>
        <label><input type="radio" name="language" value="<?= $language ?>" required> <?= $language ?></label>
      <?php endforeach; ?>
    </fieldset>
    <?php if ($error !== ''): ?><p class="error" role="alert"><?= $error ?></p><?php endif; ?>
    <button type="submit">Проголосувати</button>
  </form>
  <a href="results.php">Переглянути результати</a>
</main>
</body>
</html>
