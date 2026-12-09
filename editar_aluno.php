
<?php
require_once "conexao.php";
require_once "functions.php";

$id = $_GET["id"] ?? 0;
$resultado = buscar_aluno($conexao, $id);
$aluno = mysqli_fetch_assoc($resultado);

if (!$aluno) {
    die("Aluno não encontrado.");
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $cpf = $_POST["cpf"];
    $curso = $_POST["curso"];
    $login = $_POST["login"];
    $senha = $_POST["senha"];

    if (atualizar_aluno($conexao, $id, $nome, $cpf, $curso, $login, $senha)) {
        header("Location: listar_aluno.php");
        exit;
    } else {
        $mensagem = "Erro ao atualizar aluno.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main>
    <h1>Editar Aluno</h1>

    <p><?= htmlspecialchars($mensagem) ?></p>

    <form method="POST">

        <label>Nome:</label>
        <input type="text" name="nome"
        value="<?= htmlspecialchars($aluno["nome"]) ?>" required>

        <label>CPF:</label>
        <input type="text" name="cpf" required>

        <label>Curso:</label>
        <input type="text" name="curso"
        value="<?= htmlspecialchars($aluno["curso"]) ?>" required>

        <label>Login:</label>
        <input type="text" name="login"
        value="<?= htmlspecialchars($aluno["login"]) ?>" required>

        <label>Nova senha (deixe vazio para manter a atual):</label>
        <input type="password" name="senha">

        <button type="submit">Atualizar aluno</button>

    </form>

    <a href="listar_aluno.php">Voltar</a>
</main>

</body>
</html>
