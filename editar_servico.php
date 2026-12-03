<?php
require "config/protecao.php"; require "config/conexao.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$stmt = $conexao->prepare("SELECT * FROM servicos WHERE id = :id"); $stmt->execute([":id"=>$id]); $servico = $stmt->fetch();
if (!$servico) die("Serviço não encontrado. <a href='listar_servicos.php'>Voltar</a>");
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Editar serviço | Bicho Bom</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="formulario"><h1>Bicho Bom</h1><h2>Editar serviço</h2>
<form action="atualizar_servico.php" method="post">
<input type="hidden" name="id" value="<?= (int)$servico["id"] ?>">
<label for="nome">Nome do serviço:</label><input id="nome" name="nome" value="<?= htmlspecialchars($servico["nome"]) ?>" required>
<label for="descricao">Descrição:</label><input id="descricao" name="descricao" value="<?= htmlspecialchars($servico["descricao"]) ?>" required>
<label for="preco">Preço (R$):</label><input type="number" id="preco" name="preco" min="0.01" step="0.01" value="<?= htmlspecialchars($servico["preco"]) ?>" required>
<label for="data">Data:</label><input type="date" id="data" name="data" value="<?= htmlspecialchars($servico["data"]) ?>" required>
<label for="horario">Horário:</label><input type="time" id="horario" name="horario" value="<?= htmlspecialchars(substr($servico["horario"],0,5)) ?>" required>
<button type="submit" style="width:100%">Salvar alterações</button></form><p><a href="listar_servicos.php">Voltar para a lista</a></p>
</div></div></body></html>
