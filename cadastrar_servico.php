<?php
require "config/protecao.php";
require "config/conexao.php";
$nome = trim($_POST["nome"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");
$preco = $_POST["preco"] ?? "";
$data = $_POST["data"] ?? "";
$horario = $_POST["horario"] ?? "";
if ($nome === "" || $descricao === "" || !is_numeric($preco) || $preco < 0.01 || $data === "" || $horario === "") {
    die("Dados inválidos. <a href='cadastrar_servico.html'>Voltar</a>");
}
$sql = "INSERT INTO servicos (nome, descricao, preco, data, horario) VALUES (:nome, :descricao, :preco, :data, :horario)";
$stmt = $conexao->prepare($sql);
$stmt->execute([":nome"=>$nome, ":descricao"=>$descricao, ":preco"=>$preco, ":data"=>$data, ":horario"=>$horario]);
header("Location: listar_servicos.php?sucesso=1");
exit;
