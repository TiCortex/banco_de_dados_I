

<?
require(conexao.php);
// Bloco If que Salva os dados no Banco - atua como Create e Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "save" && $funcionarioname != "") {
    try {
        if ($id != "") {
            $stmt = $conexao->prepare("UPDATE funcionario SET funcionarioname=?, cargo=?, qtde_horas=?, vlr_horas=? WHERE id = ?");
            $stmt->bindParam(4, $id);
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
?>