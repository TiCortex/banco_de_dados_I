<?php
require(conexao.php);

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
 
// Bloco If que Salva os dados no Banco - atua como Create e Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "save" && $funcionarioname != "") {
    try {
        if ($id != "") {
            $stmt = $conexao->prepare("UPDATE funcionarios SET funcionarioname=?, cargo=?, qtde_horas=?, vlr_horas=? WHERE id = ?");
            $stmt->bindParam(4, $id);
        } else {
            $stmt = $conexao->prepare("INSERT INTO funcionarios (funcionarioname, cargo, qtde_horas, vlr_horas) VALUES (?, ?, ?, ?)");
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
 
// Bloco if que recupera as informações no formulário, etapa utilizada pelo Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "upd" && $id != "") {
    try {
        $stmt = $conexao->prepare("SELECT * FROM funcionarios WHERE id = ?");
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
 
// Bloco if utilizado pela etapa Delete
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "del" && $id != "") {
    try {
        $stmt = $conexao->prepare("DELETE FROM funcionarios WHERE id = ?");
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
            <meta charset="UTF-8">
            <title>Registro de Funcionários</title>
        </head>
        <body>
            <form action="?act=save" method="POST" name="form1" >
                <h1>Registro de Funcionários</h1>
                <hr>
                <input type="hidden" name="id" <?php
                 
                // Preenche o id no campo id com um valor "value"
                if (isset($id) && $id != null || $id != "") {
                    echo "value=\"{$id}\"";
                }
                ?> />
                Funcionário:
               <input type="text" name="funcionarioname" <?php
 
               // Preenche o funcionarioname no campo funcionarioname com um valor "value"
               if (isset($funcionarioname) && $funcionarioname != null || $funcionarioname != "") {
                   echo "value=\"{$funcionarioname}\"";
               }
               ?> />
               Cargo:
               <input type="text" name="cargo" <?php
 
               // Preenche o cargo no campo cargo com um valor "value"
               if (isset($cargo) && $cargo != null || $cargo != "") {
                   echo "value=\"{$cargo}\"";
               }
               ?> />
               Qtde. Horas:
               <input type="text" name="qtde_horas" <?php
 
               // Preenche o qtde_horas no campo qtde_horas com um valor "value"
               if (isset($qtde_horas) && $qtde_horas != null || $qtde_horas != "") {
                   echo "value=\"{$qtde_horas}\"";
               }
               ?> />
               Vlr. Horas:
               <input type="text" name="vlr_horas" <?php
 
               // Preenche o vlr_horas no campo vlr_horas com um valor "value"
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
 
                // Bloco que realiza o papel do Read - recupera os dados e apresenta na tela
                try {
                    $stmt = $conexao->prepare("SELECT * FROM funcionarios");
                    if ($stmt->execute()) {
                        while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {
                            echo "<tr>";
                            echo "<td>".$rs->funcionarioname."</td><td>".$rs->cargo."</td><td>".$rs->qtde_horas
                                       ."</td><td><center><a href=\"?act=upd&id=".$rs->id."\">[Alterar]</a>"
                                       ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"
                                       ."<a href=\"?act=del&id=".$rs->id."\">[Excluir]</a></center></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "Erro: Não foi possível recuperar os dados do banco de dados";
                    }
                } catch (PDOException $erro) {
                    echo "Erro: ".$erro->getMessage();
                }
                ?>
            </table>
        </body>
    </html>