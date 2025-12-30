<?php
$conn = new PDO(
  "mysql:host=localhost;dbname=portfolio_db",
  "root",
  "",
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
