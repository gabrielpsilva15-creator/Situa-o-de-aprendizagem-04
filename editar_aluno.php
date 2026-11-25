
<?php

require_once "conexao.php";
require_once "functions.php";

$id_aluno = (int)($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $cpf = trim($_POST["cpf"]);
    $curso = trim($_POST["curso"]);
    $login = trim($_POST["login"]);
    $senha = $_POST["senha"];

    if (atualizar_aluno($conexao, $id_aluno, $nome, $cpf, $curso, $login, $senha)) {

        header("Location: listar_alunos.php");
        exit;

    } else {

        echo "Não foi possível atualizar.";
    }
}

$resultado = buscar_aluno($conexao, $id_aluno);

$aluno = mysqli_fetch_assoc($resultado);

if (!$aluno) {
    die("Aluno não encontrado.");
}

?>

<h1>Editar aluno</h1>

<form method="POST">

    Nome:
    <input type="text" name="nome"
    value="<?= htmlspecialchars($aluno["nome"]) ?>" required>
    <br><br>

    CPF:
    <input type="text" name="cpf"
    placeholder="Digite novamente o CPF" required>
    <br><br>

    Curso:
    <input type="text" name="curso"
    value="<?= htmlspecialchars($aluno["curso"]) ?>" required>
    <br><br>

    Login:
    <input type="text" name="login"
    value="<?= htmlspecialchars($aluno["login"]) ?>" required>
    <br><br>

    Nova senha:
    <input type="password" name="senha">
    <br><br>

    <small>Deixe a senha vazia para manter a atual.</small>

    <br><br>

    <button type="submit">Salvar alterações</button>

</form>

<br>

<a href="listar_alunos.php">Voltar</a>
