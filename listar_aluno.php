
<?php
require_once "conexao.php";
require_once "functions.php";

$resultado = listar_alunos_com_foto($conexao);

if (!$resultado) {
    die("Erro ao listar alunos: " . mysqli_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Alunos cadastrados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main>
        <h1>Alunos cadastrados</h1>

        <table>
            <tr>
                <th>Foto</th>
                <th>ID</th>
                <th>Nome</th>
                <th>CPF (MD5)</th>
                <th>Curso</th>
                <th>Login</th>
                <th>Ações</th>
            </tr>

            <?php while ($aluno = mysqli_fetch_assoc($resultado)) { ?>

            <tr>
                <td>
                    <?php if (!empty($aluno["foto"])) { ?>

                        <img src="uploads/<?= htmlspecialchars($aluno["foto"]) ?>"
                        class="foto" alt="Foto do aluno">

                    <?php } else { ?>

                        Sem foto

                    <?php } ?>
                </td>

                <td><?= $aluno["id_aluno"] ?></td>
                <td><?= htmlspecialchars($aluno["nome"]) ?></td>
                <td><?= htmlspecialchars($aluno["cpf"]) ?></td>
                <td><?= htmlspecialchars($aluno["curso"]) ?></td>
                <td><?= htmlspecialchars($aluno["login"]) ?></td>

                <td>
                    <a href="editar_aluno.php?id=<?= $aluno["id_aluno"] ?>">Editar</a>

                    <a href="excluir_aluno.php?id=<?= $aluno["id_aluno"] ?>"
                    onclick="return confirm('Deseja excluir este aluno?')">Excluir</a>
                </td>
            </tr>

            <?php } ?>

        </table>

        <a href="gravar_aluno.php">Cadastrar aluno</a>
        <a href="index.php">Voltar ao menu</a>

    </main>

</body>
</html>
