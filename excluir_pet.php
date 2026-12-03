<?php
require "config/protecao.php"; require "config/conexao.php";
$id=filter_input(INPUT_GET,"id",FILTER_VALIDATE_INT);
if($id){$stmt=$conexao->prepare("SELECT foto FROM pets WHERE id=:id");$stmt->execute([":id"=>$id]);$pet=$stmt->fetch();if($pet){$del=$conexao->prepare("DELETE FROM pets WHERE id=:id");$del->execute([":id"=>$id]);if($pet["foto"]&&is_file("uploads/".$pet["foto"]))unlink("uploads/".$pet["foto"]);}}
header("Location: listar_pets.php"); exit;
