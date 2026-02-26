<?php

require "db.php";

$title = "Komentáře";

require "components/header.php";

$komentare = $pdo->query("SELECT * FROM komentare ORDER BY datum DESC")->fetchAll();

?>
<section class="card">
<h2>Přidat komentář</h2>
<?php if (isset($_GET["ok"])): ?>
<div class="msg ok">Uloženo ✅</div>
<?php endif; ?>
<?php if (isset($_GET["err"])): ?>
<div class="msg err">Chyba: <?= htmlspecialchars($_GET["err"]) ?></div>
<?php endif; ?>
<form action="uloz.php" method="POST">
<label>Jméno</label>
<input type="text" name="jmeno" required maxlength="80" placeholder="např. Owaku">
<label>Komentář</label>
<textarea name="komentar" required placeholder="Napiš komentář..."></textarea>
<button type="submit">Odeslat</button>
</form>
</section>
<section class="card">
<h2>Všechny komentáře</h2>
<?php if (!$komentare): ?>
<p>Zatím žádné komentáře.</p>
<?php else: ?>
<?php foreach ($komentare as $k): ?>
<div class="comment">
<div class="meta">
<strong><?= htmlspecialchars($k["jmeno"]) ?></strong>
<span><?= htmlspecialchars($k["datum"]) ?></span>
</div>
<p><?= nl2br(htmlspecialchars($k["komentar"])) ?></p>
</div>
<?php endforeach; ?>
<?php endif; ?>
</section>
<?php require "components/footer.php"; ?>
 