<?php
try {
    $conexao = new PDO(
        "mysql:host=127.0.0.1;dbname=bicho_bom;charset=utf8mb4",
        "root",
        ""
    );
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $erro) {
    die("Erro ao conectar com o banco de dados. Verifique o XAMPP e o banco bicho_bom.");
}
