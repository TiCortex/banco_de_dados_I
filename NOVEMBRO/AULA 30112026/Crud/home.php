<?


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
                funcionarioname:
               <input type="text" name="funcionarioname" <?php
 
               // Preenche o funcionarioname no campo funcionarioname com um valor "value"
               if (isset($funcionarioname) && $funcionarioname != null || $funcionarioname != "") {
                   echo "value=\"{$funcionarioname}\"";
               }
               ?> />
               E-mail:
               <input type="text" name="cargo" <?php
 
               // Preenche o cargo no campo cargo com um valor "value"
               if (isset($cargo) && $cargo != null || $cargo != "") {
                   echo "value=\"{$cargo}\"";
               }
               ?> />
               Qtde Horas:
               <input type="text" name="qtde_horas" <?php
 
               // Preenche o qtde_horas no campo qtde_horas com um valor "value"
               if (isset($qtde_horas) && $qtde_horas != null || $qtde_horas != "") {
                   echo "value=\"{$qtde_horas}\"";
               }
               ?> />
               Vlr Horas:
               <input type="text" name="qtde_horas" <?php
 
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
                    require(conexao.php);
                // Bloco que realiza o papel do Read - recupera os dados e apresenta na tela
                try {
                    $stmt = $conexao->prepare("SELECT * FROM funcionario");
                    if ($stmt->execute()) {
                        while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {
                            echo "<tr>";
                            echo "<td>".$rs->funcionarioname."</td><td>".$rs->cargo."</td><td>".$rs->qtde_horas."</td><td>".$rs->vlr_horas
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