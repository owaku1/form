<?php

require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

  header("Location: index.php?err=neplatny_pristup");

  exit;

}

$jmeno = trim($_POST["jmeno"] ?? "");

$komentar = trim($_POST["komentar"] ?? "");

if ($jmeno === "" || $komentar === "") {

  header("Location: index.php?err=vypln_jmeno_a_komentar");

  exit;

}

$stmt = $pdo->prepare("INSERT INTO komentare (jmeno, komentar) VALUES (:jmeno, :komentar)");

$stmt->execute([

  ":jmeno" => $jmeno,

  ":komentar" => $komentar

]);

header("Location: index.php?ok=1");

exit;
 