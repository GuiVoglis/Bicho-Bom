<?php
session_start();
require "config/conexao.php";
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$stmt = $conexao->prepare("SELECT id, nome, email, senha FROM funcionarios WHERE email = :email");
$stmt->execute([":email" => $email]);
$funcionario = $stmt->fetch();
if ($funcionario && password_verify($senha, $funcionario["senha"])) {
    session_regenerate_id(true);
    $_SESSION["usuario"] = $funcionario["nome"];
    $_SESSION["funcionario_id"] = $funcionario["id"];
    header("Location: index.php");
    exit;
}
header("Location: login.html?erro=1");
exit;
