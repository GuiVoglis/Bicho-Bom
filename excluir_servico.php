<?php
require "config/protecao.php"; require "config/conexao.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id) { $stmt=$conexao->prepare("DELETE FROM servicos WHERE id=:id"); $stmt->execute([":id"=>$id]); }
header("Location: listar_servicos.php"); exit;
