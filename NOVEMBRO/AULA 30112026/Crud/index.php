<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (isset($_POST["id"]) && $_POST["id"] != null) ? $_POST["id"] : "";
    $funcionarioname = (isset($_POST["funcionarioname"]) && $_POST["funcionarioname"] != null) ? $_POST["funcionarioname"] : "";
    $cargo = (isset($_POST["cargo"]) && $_POST["cargo"] != null) ? $_POST["cargo"] : "";
    $qtde_horas = (isset($_POST["qtde_horas"]) && $_POST["qtde_horas"] != null) ? $_POST["qtde_horas"] : "";
    $vlr_horas = (isset($_POST["vlr_horas"]) && $_POST["vlr_horas"] != null) ? $_POST["vlr_horas"] : "";
} else if (!isset($id)) {

     $id = (isset($_GET["id"]) && $_GET["id"] != null) ? $_GET["id"] : "";
     $funcionarioname = NULL;
     $cargo = NULL;
     $qtde_horas = NULL;
     $vlr_horas = NULL;
  }

try {
    $conexao = new PDO("mysql:host=localhost;dbname=crud", "root", "");
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->exec("set names utf8");
} catch (PDOException $erro) {
    echo "Erro na conexão:".$erro->getMessage();
}
 

if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "save" && $funcionarioname != "") {
    try {
 if ($id != "") {
    $stmt = $conexao->prepare("UPDATE funcionario SET funcionarioname=?, cargo=?, qtde_horas=?, vlr_horas=? WHERE id = ?");
    $stmt->bindParam(5, $id);
} else {
    $stmt = $conexao->prepare("INSERT INTO funcionario (funcionarioname, cargo, qtde_horas, vlr_horas) VALUES (?, ?, ?, ?)");
}
$stmt->bindParam(1, $funcionarioname);
$stmt->bindParam(2, $cargo);
$stmt->bindParam(3, $qtde_horas);
$stmt->bindParam(4, $vlr_horas);
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                echo "Dados cadastrados com sucesso!";
                $id = null;
                $funcionarioname = null;
                $cargo = null;
                $qtde_horas = null;
                $vlr_horas = null;
            } else {
                echo "Erro ao tentar efetivar cadastro";
            }
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: ".$erro->getMessage();
    }
}
 
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "upd" && $id != "") {
    try {
        $stmt = $conexao->prepare("SELECT * FROM funcionario WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $rs = $stmt->fetch(PDO::FETCH_OBJ);
            $id = $rs->id;
            $funcionarioname = $rs->funcionarioname;
            $cargo = $rs->cargo;
            $qtde_horas = $rs->qtde_horas;
            $vlr_horas = $rs->vlr_horas;
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: ".$erro->getMessage();
    }
}
 

if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "del" && $id != "") {
    try {
        $stmt = $conexao->prepare("DELETE FROM funcionario WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            echo "Registo foi excluído com êxito";
            $id = null;
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: ".$erro->getMessage();
    }
}
?>
<!DOCTYPE html>
    <html>
        <head>
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Paytone+One&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="estilo.css">
            <meta charset="UTF-8">
            <title>Registro de Funcionários</title>
        </head>
        <body>
            <center>
                <table border="" width="1200px" >
                   


            <form action="?act=save" method="POST" name="form1" >
                <h1>Registro de Formulários</h1>
                <hr>
                <input type="hidden" name="id" <?php
                 

                if (isset($id) && $id != null || $id != "") {
                    echo "value=\"{$id}\"";
                }
                ?> />
               <label for="funcionarioname" class="rotulo-campo">Funcionário:</label>
               <input type="text" name="funcionarioname" <?php
 

               if (isset($funcionarioname) && $funcionarioname != null || $funcionarioname != "") {
                   echo "value=\"{$funcionarioname}\"";
               }
               ?> />
               <label for="cargo" class="rotulo-campo">Cargo:</label>
               <input type="text" name="cargo" <?php
 

               if (isset($cargo) && $cargo != null || $cargo != "") {
                   echo "value=\"{$cargo}\"";
               }
               ?> />
               <label for="qtde_horas" class="rotulo-campo">Qtde. Horas:</label>
               
               <input type="text" name="qtde_horas" <?php

               if (isset($qtde_horas) && $qtde_horas != null || $qtde_horas != "") {
                   echo "value=\"{$qtde_horas}\"";
               }
               ?> />
               <label for="vlr_horas" class="rotulo-campo">Vlr. Horas:</label>
               <input type="text" name="vlr_horas" <?php


                if (isset($vlr_horas) && $vlr_horas != null || $vlr_horas != "") {
                echo "value=\"{$vlr_horas}\"";
                }
                ?> />
               <input type="submit" value="salvar" />
               <input type="reset" value="Novo" />
               <hr>
            </form>
            <table border="1" width="100%">
                <tr>
                    <th>Funcionário</th>
                    <th>Cargo</th>
                    <th>Qtde. Horas</th>
                    <th>Vlr. Horas</th>
                    <th>Ações</th>
                </tr>
                <?php

try {
    $stmt = $conexao->prepare("SELECT * FROM funcionario");
    if ($stmt->execute()) {
        while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {
            echo "<tr>";
            echo "<td>".$rs->funcionarioname."</td><td>".$rs->cargo."</td><td>".$rs->qtde_horas."</td><td>".$rs->vlr_horas."</td><td><center><a href=\"?act=upd&id=".$rs->id."\" 'class='btn-imagem' title='alterar'><img src='editar.png' alt='Editar'></a>"
                ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"
                ."<a href=\"?act=del&id=".$rs->id."\" 'class='btn-imagem' title='excluir'><img src='excluir.png' alt='Excluir'></a></center></td>";
            echo "</tr>";
        }
    } else {
        echo "Erro: Não foi possível recuperar os dados do banco de dados";
    }
} catch (PDOException $erro) {
    echo "Erro: ".$erro->getMessage();
                    echo "Erro: ".$erro->getMessage();
                }
                ?>
            </table>
        </body>
    </html>