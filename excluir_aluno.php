
<?php
require_once "conexao.php";
require_once "functions.php";

$id = $_GET["id"] ?? 0;

$sql = "SELECT foto FROM alunos WHERE id_aluno = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$aluno = mysqli_fetch_assoc($resultado);

if ($aluno) {

    if (excluir_aluno($conexao, $id)) {

        if (!empty($aluno["foto"])) {
            $caminho = __DIR__ . "/uploads/" . basename($aluno["foto"]);

            if (is_file($caminho)) {
                unlink($caminho);
            }
        }

        header("Location: listar_aluno.php");
        exit;

    } else {
        die("Erro ao excluir aluno.");
    }

} else {
    die("Aluno não encontrado.");
}
?>
