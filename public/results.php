<?php
$counts = ['C++' => 0, 'PHP' => 0, 'Java' => 0];
$file = @fopen(__DIR__ . '/votes.txt', 'rb');
$ok = $file && flock($file, LOCK_SH);
if ($ok) {
    while (($line = fgets($file)) !== false) {
        $language = trim($line);
        if (isset($counts[$language])) {
            $counts[$language]++;
        }
    }
    $ok = feof($file);
    flock($file, LOCK_UN);
}
if ($file) {
    fclose($file);
}
if (!$ok) {
    http_response_code(500);
}
$total = array_sum($counts);
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Результати голосування</title>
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
  <h1>Результати голосування</h1>
  <?php if (!$ok): ?>
    <p class="error" role="alert">Не вдалося прочитати результати.</p>
  <?php else: ?>
    <p>Усього голосів: <strong><?= $total ?></strong></p>
    <table>
      <thead><tr><th scope="col">Мова</th><th scope="col">Голоси</th><th scope="col">Частка</th></tr></thead>
      <tbody>
      <?php foreach ($counts as $language => $count): ?>
        <tr><th scope="row"><?= $language ?></th><td><?= $count ?></td>
          <td><?= $total ? number_format(100 * $count / $total, 1, ',', '') : '0,0' ?> %</td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
  <p><a href="index.php">Повернутися до голосування</a></p>
</main>
</body>
</html>
