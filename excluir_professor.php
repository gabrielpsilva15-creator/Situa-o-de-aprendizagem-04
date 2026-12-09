
<?php
require_once "conexao.php";
require_once "functions.php";

$id = $_GET["id"] ?? 0;

$sql = "SELECT foto FROM professores WHERE id_professor = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$professor = mysqli_fetch_assoc($resultado);

if ($professor) {

    if (excluir_professor($conexao, $id)) {

        if (!empty($professor["foto"])) {
            $caminho = __DIR__ . "/uploads/" . basename($professor["foto"]);

            if (is_file($caminho)) {
                unlink($caminho);
            }
        }

        header("Location: listar_professores.php");
        exit;

    } else {
        die("Erro ao excluir professor.");
    }

} else {
    die("Professor não encontrado.");
}
?>
