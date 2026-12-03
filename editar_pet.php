<?php
require "config/protecao.php"; require "config/conexao.php";
$id=filter_input(INPUT_GET,"id",FILTER_VALIDATE_INT); $stmt=$conexao->prepare("SELECT * FROM pets WHERE id=:id"); $stmt->execute([":id"=>$id]); $pet=$stmt->fetch();
if(!$pet) die("Pet não encontrado. <a href='listar_pets.php'>Voltar</a>");
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Editar pet | Bicho Bom</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="formulario"><h1>Bicho Bom</h1><h2>Editar pet</h2>
<form action="atualizar_pet.php" method="post" enctype="multipart/form-data"><input type="hidden" name="id" value="<?= (int)$pet["id"] ?>">
<label for="nome">Nome do pet:</label><input id="nome" name="nome" value="<?= htmlspecialchars($pet["nome"]) ?>" required>
<label for="dono">Dono:</label><input id="dono" name="dono" value="<?= htmlspecialchars($pet["dono"]) ?>" required>
<label for="especie">Espécie:</label><select id="especie" name="especie" required><?php foreach(["Cachorro","Gato","Ave","Roedor","Outro"] as $op): ?><option value="<?= $op ?>" <?= $pet["especie"]===$op?"selected":"" ?>><?= $op ?></option><?php endforeach; ?></select>
<label for="raca">Raça:</label><input id="raca" name="raca" value="<?= htmlspecialchars($pet["raca"]) ?>" required>
<label for="sexo">Sexo:</label><select id="sexo" name="sexo" required><?php foreach(["Macho","Fêmea"] as $op): ?><option value="<?= $op ?>" <?= $pet["sexo"]===$op?"selected":"" ?>><?= $op ?></option><?php endforeach; ?></select>
<label for="idade">Idade (anos):</label><input type="number" id="idade" name="idade" min="0" value="<?= (int)$pet["idade"] ?>" required>
<?php if($pet["foto"]): ?><p>Foto atual:</p><img class="pet-foto" src="uploads/<?= rawurlencode($pet["foto"]) ?>" alt="Foto atual"><?php endif; ?>
<label for="foto">Trocar foto (opcional, máximo 2 MB):</label><input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp,.gif">
<button type="submit" style="width:100%">Salvar alterações</button></form><p><a href="listar_pets.php">Voltar para a lista</a></p></div></div></body></html>
