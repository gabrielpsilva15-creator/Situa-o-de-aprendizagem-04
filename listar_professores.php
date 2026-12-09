
<?php
require_once "conexao.php";
require_once "functions.php";

$resultado = listar_professores_com_foto($conexao);

if (!$resultado) {
    die("Erro ao listar professores: " . mysqli_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Professores cadastrados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main>
        <h1>Professores cadastrados</h1>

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

            <?php while ($professor = mysqli_fetch_assoc($resultado)) { ?>

            <tr>
                <td>
                    <?php if (!empty($professor["foto"])) { ?>

                        <img src="uploads/<?= htmlspecialchars($professor["foto"]) ?>"
                        class="foto" alt="Foto do professor">

                    <?php } else { ?>

                        Sem foto

                    <?php } ?>
                </td>

                <td><?= $professor["id_professor"] ?></td>
                <td><?= htmlspecialchars($professor["nome"]) ?></td>
                <td><?= htmlspecialchars($professor["cpf"]) ?></td>
                <td><?= htmlspecialchars($professor["curso"]) ?></td>
                <td><?= htmlspecialchars($professor["login"]) ?></td>

                <td>
                    <a href="editar_professor.php?id=<?= $professor["id_professor"] ?>">Editar</a>

                    <a href="excluir_professor.php?id=<?= $professor["id_professor"] ?>"
                    onclick="return confirm('Deseja excluir este professor?')">Excluir</a>
                </td>
            </tr>

            <?php } ?>

        </table>

        <a href="gravar_professor.php">Cadastrar professor</a>
        <a href="index.php">Voltar ao menu</a>

    </main>

</body>
</html>
