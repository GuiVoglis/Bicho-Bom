<?php require "config/protecao.php"; ?>
<!DOCTYPE html><html lang="pt-BR"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel | Bicho Bom</title><link rel="stylesheet" href="style.css">
</head><body><div class="container">
<div class="painel" style="text-align:center">
<img src="logo.png" alt="Logo Bicho Bom" class="logo" onerror="this.style.display='none'">
<h1>Bicho Bom</h1>
<p class="subtitulo">Sistema de gerenciamento do pet shop</p>
<h2>Bem-vindo, <?= htmlspecialchars($_SESSION["usuario"]) ?>!</h2>
<p>O que você deseja fazer hoje?</p>
<nav class="menu">
<a class="botao" href="cadastrar_servico.html">Cadastrar serviço</a>
<a class="botao" href="listar_servicos.php">Listar serviços</a>
<a class="botao secundario" href="cadastrar_pet.html">Cadastrar pet</a>
<a class="botao secundario" href="listar_pets.php">Listar pets</a>
<a class="botao secundario" href="sobre.html">Sobre a Bicho Bom</a>
<a class="botao perigo" href="logout.php">Sair</a>
</nav></div><p class="rodape">Bicho Bom © 2026 | Cuidando com carinho.</p>
</div></body></html>
