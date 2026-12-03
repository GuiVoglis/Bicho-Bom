<?php
require "config/protecao.php"; require "config/conexao.php";
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$nome = trim($_POST["nome"] ?? ""); $descricao = trim($_POST["descricao"] ?? "");
$preco = $_POST["preco"] ?? ""; $data = $_POST["data"] ?? ""; $horario = $_POST["horario"] ?? "";
if (!$id || $nome==="" || $descricao==="" || !is_numeric($preco) || $preco<0.01 || $data==="" || $horario==="") die("Dados inválidos.");
$stmt = $conexao->prepare("UPDATE servicos SET nome=:nome, descricao=:descricao, preco=:preco, data=:data, horario=:horario WHERE id=:id");
$stmt->execute([":nome"=>$nome,":descricao"=>$descricao,":preco"=>$preco,":data"=>$data,":horario"=>$horario,":id"=>$id]);
header("Location: listar_servicos.php"); exit;
