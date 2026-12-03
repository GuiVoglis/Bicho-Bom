<?php
require "config/protecao.php"; require "config/conexao.php";
$resultado = $conexao->query("SELECT * FROM servicos ORDER BY data DESC, horario DESC");
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Serviços | Bicho Bom</title><link rel="stylesheet" href="style.css"></head>
<body><div class="container"><h1>Bicho Bom</h1><p class="subtitulo">Serviços cadastrados</p><div class="painel">
<h2>Lista de serviços</h2><?php if(isset($_GET["sucesso"])) echo "<p class='mensagem'>Serviço cadastrado com sucesso!</p>"; ?>
<div class="tabela-wrap"><table><tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Preço</th><th>Data</th><th>Horário</th><th>Ações</th></tr>
<?php while($servico = $resultado->fetch()) { ?><tr>
<td><?= (int)$servico["id"] ?></td><td><?= htmlspecialchars($servico["nome"]) ?></td><td><?= htmlspecialchars($servico["descricao"]) ?></td>
<td>R$ <?= number_format($servico["preco"],2,",",".") ?></td><td><?= date("d/m/Y", strtotime($servico["data"])) ?></td><td><?= htmlspecialchars(substr($servico["horario"],0,5)) ?></td>
<td><a href="editar_servico.php?id=<?= (int)$servico["id"] ?>">Editar</a> | <a href="excluir_servico.php?id=<?= (int)$servico["id"] ?>" onclick="return confirm('Deseja excluir este serviço?')">Excluir</a></td>
</tr><?php } ?></table></div>
<div class="acoes"><a class="botao" href="cadastrar_servico.html">Novo serviço</a><a class="botao secundario" href="index.php">Voltar ao painel</a></div>
</div></div></body></html>
