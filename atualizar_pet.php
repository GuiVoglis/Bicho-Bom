<?php
require "config/protecao.php"; require "config/conexao.php";
$id=filter_input(INPUT_POST,"id",FILTER_VALIDATE_INT); $nome=trim($_POST["nome"]??""); $dono=trim($_POST["dono"]??"");
$especie=$_POST["especie"]??""; $raca=trim($_POST["raca"]??""); $sexo=$_POST["sexo"]??""; $idade=filter_input(INPUT_POST,"idade",FILTER_VALIDATE_INT);
$validas=["Cachorro","Gato","Ave","Roedor","Outro"];
if(!$id||$nome===""||$dono===""||!in_array($especie,$validas,true)||$raca===""||!in_array($sexo,["Macho","Fêmea"],true)||$idade===false||$idade===null||$idade<0) die("Dados inválidos.");
$busca=$conexao->prepare("SELECT foto FROM pets WHERE id=:id"); $busca->execute([":id"=>$id]); $atual=$busca->fetch(); if(!$atual) die("Pet não encontrado.");
$foto=$atual["foto"];
if(isset($_FILES["foto"])&&$_FILES["foto"]["error"]!==UPLOAD_ERR_NO_FILE) {
 if($_FILES["foto"]["error"]!==UPLOAD_ERR_OK) die("Erro no envio da foto.");
 $ext=strtolower(pathinfo($_FILES["foto"]["name"],PATHINFO_EXTENSION));
 if(!in_array($ext,["jpg","jpeg","png","webp","gif"],true)) die("Formato de foto inválido.");
 if($_FILES["foto"]["size"]>2*1024*1024) die("A foto deve ter no máximo 2 MB.");
 $nova=uniqid("pet_",true).".".$ext;
 if(!move_uploaded_file($_FILES["foto"]["tmp_name"],"uploads/".$nova)) die("Falha ao salvar foto.");
 if($foto && is_file("uploads/".$foto)) unlink("uploads/".$foto);
 $foto=$nova;
}
$stmt=$conexao->prepare("UPDATE pets SET nome=:nome,dono=:dono,especie=:especie,raca=:raca,sexo=:sexo,idade=:idade,foto=:foto WHERE id=:id");
$stmt->execute([":nome"=>$nome,":dono"=>$dono,":especie"=>$especie,":raca"=>$raca,":sexo"=>$sexo,":idade"=>$idade,":foto"=>$foto,":id"=>$id]);
header("Location: listar_pets.php"); exit;
