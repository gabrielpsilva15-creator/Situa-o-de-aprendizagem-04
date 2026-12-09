
<?php
require_once "conexao.php";
require_once "functions.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $cpf = $_POST["cpf"];
    $curso = $_POST["curso"];
    $login = $_POST["login"];
    $senha = $_POST["senha"];

    if (gravar_aluno($conexao, $nome, $cpf, $curso, $login, $senha)) {

        $foto = enviar_foto($_FILES["foto"], __DIR__ . "/uploads");

        if ($foto !== false) {

            if (atualizar_foto_aluno($conexao, md5($cpf), $foto)) {
                $mensagem = "Aluno cadastrado com foto!";
            } else {
                $mensagem = "Aluno cadastrado, mas não foi possível salvar a foto no banco.";
            }

        } else {
            $mensagem = "Aluno cadastrado, mas houve erro ao enviar a foto.";
        }

   } else {
    $mensagem = "Erro ao cadastrar aluno: " . mysqli_error($conexao);
}
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main>
        <h1>Cadastro de Aluno</h1>

        <p><?= htmlspecialchars($mensagem) ?></p>

        <form method="POST" enctype="multipart/form-data">

            <label>Nome:</label>
            <input type="text" name="nome" required>

            <label>CPF:</label>
            <input type="text" name="cpf" required>

            <label>Curso:</label>
            <input type="text" name="curso" required>

            <label>Login:</label>
            <input type="text" name="login" required>

            <label>Senha:</label>
            <input type="password" name="senha" required>

            <label>Foto:</label>
            <input type="file" name="foto"
            accept="image/jpeg,image/png,image/webp" required>

            <button type="submit">Gravar aluno</button>

        </form>

        <a href="index.php">Voltar ao menu</a>
    </main>

</body>
</html>
