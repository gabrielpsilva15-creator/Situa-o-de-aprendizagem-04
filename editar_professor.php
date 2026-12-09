
<?php
require_once "conexao.php";
require_once "functions.php";

$id = $_GET["id"] ?? 0;
$resultado = buscar_professor($conexao, $id);
$professor = mysqli_fetch_assoc($resultado);

if (!$professor) {
    die("Professor não encontrado.");
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $cpf = $_POST["cpf"];
    $curso = $_POST["curso"];
    $login = $_POST["login"];
    $senha = $_POST["senha"];

    if (atualizar_professor($conexao, $id, $nome, $cpf, $curso, $login, $senha)) {
        header("Location: listar_professores.php");
        exit;
    } else {
        $mensagem = "Erro ao atualizar professor.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Professor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main>
    <h1>Editar Professor</h1>

    <p><?= htmlspecialchars($mensagem) ?></p>

    <form method="POST">

        <label>Nome:</label>
        <input type="text" name="nome"
        value="<?= htmlspecialchars($professor["nome"]) ?>" required>

        <label>CPF:</label>
        <input type="text" name="cpf" required>

        <label>Curso:</label>
        <input type="text" name="curso"
        value="<?= htmlspecialchars($professor["curso"]) ?>" required>

        <label>Login:</label>
        <input type="text" name="login"
        value="<?= htmlspecialchars($professor["login"]) ?>" required>

        <label>Nova senha (deixe vazio para manter a atual):</label>
        <input type="password" name="senha">

        <button type="submit">Atualizar professor</button>

    </form>

    <a href="listar_professores.php">Voltar</a>
</main>

</body>
</html>
