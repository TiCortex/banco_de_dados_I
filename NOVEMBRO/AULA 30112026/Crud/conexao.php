<?php
/**
 * Projeto de aplicação CRUD utilizando PDO - Registro de Funcionários
 *
 */
 
// Verificar se foi enviando dados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (isset($_POST["id"]) && $_POST["id"] != null) ? $_POST["id"] : "";
    $funcionarioname = (isset($_POST["funcionarioname"]) && $_POST["funcionarioname"] != null) ? $_POST["funcionarioname"] : "";
    $cargo = (isset($_POST["cargo"]) && $_POST["cargo"] != null) ? $_POST["cargo"] : "";
    $qtde_horas = (isset($_POST["qtde_horas"]) && $_POST["qtde_horas"] != null) ? $_POST["qtde_horas"] : "";
    $vlr_horas = (isset($_POST["vlr_horas"]) && $_POST["vlr_horas"] != null) ? $_POST["vlr_horas"] : NULL;
} else if (!isset($id)) {
    // Se não se não foi setado nenhum valor para variável $id
    $id = (isset($_GET["id"]) && $_GET["id"] != null) ? $_GET["id"] : "";
    $funcionarioname = NULL;
    $cargo = NULL;
    $qtde_horas = NULL;
    $vlr_horas = NULL;
}
 
// Cria a conexão com o banco de dados
try {
    $conexao = new PDO("mysql:host=localhost;dbname=crud", "root", "");
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->exec("set names utf8");
} catch (PDOException $erro) {
    echo "Erro na conexão:".$erro->getMessage();
}
?>
