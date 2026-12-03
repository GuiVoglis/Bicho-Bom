<?php
require "config/protecao.php"; require "config/conexao.php";
$nome=trim($_POST["nome"]??""); $dono=trim($_POST["dono"]??""); $especie=$_POST["especie"]??"";
$raca=trim($_POST["raca"]??""); $sexo=$_POST["sexo"]??""; $idade=filter_input(INPUT_POST,"idade",FILTER_VALIDATE_INT);
$especies=["Cachorro","Gato","Ave","Roedor","Outro"]; $sexos=["Macho","Fêmea"];
if($nome===""||$dono===""||!in_array($especie,$especies,true)||$raca===""||!in_array($sexo,$sexos,true)||$idade===false||$idade===null||$idade<0) die("Preencha os dados corretamente.");
$foto=null;
if(isset($_FILES["foto"]) && $_FILES["foto"]["error"]!==UPLOAD_ERR_NO_FILE) {
    if($_FILES["foto"]["error"]!==UPLOAD_ERR_OK) die("Erro no envio da foto.");
    $permitidas=["jpg","jpeg","png","webp","gif"];
    $ext=strtolower(pathinfo($_FILES["foto"]["name"],PATHINFO_EXTENSION));
    if(!in_array($ext,$permitidas,true)) die("Formato não permitido. Use JPG, PNG, WEBP ou GIF.");
    if($_FILES["foto"]["size"]>2*1024*1024) die("A foto deve ter no máximo 2 MB.");
    if(!is_dir("uploads")) mkdir("uploads",0755,true);
    $foto=uniqid("pet_",true).".".$ext;
    if(!move_uploaded_file($_FILES["foto"]["tmp_name"],"uploads/".$foto)) die("Não foi possível salvar a foto.");
}
$stmt=$conexao->prepare("INSERT INTO pets(nome,dono,especie,raca,sexo,idade,foto) VALUES(:nome,:dono,:especie,:raca,:sexo,:idade,:foto)");
$stmt->execute([":nome"=>$nome,":dono"=>$dono,":especie"=>$especie,":raca"=>$raca,":sexo"=>$sexo,":idade"=>$idade,":foto"=>$foto]);
header("Location: listar_pets.php"); exit;
