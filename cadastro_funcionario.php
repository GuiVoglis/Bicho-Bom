<?php
require "config/conexao.php";
$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
if ($nome === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
    die("Preencha os campos corretamente. A senha deve ter pelo menos 6 caracteres. <a href='cadastro_funcionario.html'>Voltar</a>");
}
$verifica = $conexao->prepare("SELECT id FROM funcionarios WHERE email = :email");
$verifica->execute([":email" => $email]);
if ($verifica->rowCount() > 0) {
    die("Este e-mail já está cadastrado. <a href='cadastro_funcionario.html'>Voltar</a>");
}
$hash = password_hash($senha, PASSWORD_DEFAULT);
$insere = $conexao->prepare("INSERT INTO funcionarios (nome, email, senha) VALUES (:nome, :email, :senha)");
$insere->execute([":nome" => $nome, ":email" => $email, ":senha" => $hash]);
echo "Funcionário cadastrado com sucesso! <a href='login.html'>Fazer login</a>";
