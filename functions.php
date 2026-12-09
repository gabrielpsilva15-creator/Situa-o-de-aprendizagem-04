
<?php

// FUNÇÕES PARA ALUNOS

function gravar_aluno($conexao, $nome, $cpf, $curso, $login, $senha) {

    $cpf_md5 = md5($cpf);
    $senha_md5 = md5($senha);

    $sql = "INSERT INTO alunos
    (nome, cpf, curso, login, senha)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die("Erro ao preparar cadastro do aluno: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nome,
        $cpf_md5,
        $curso,
        $login,
        $senha_md5
    );

    if (!mysqli_stmt_execute($stmt)) {
        die("Erro ao cadastrar aluno: " . mysqli_stmt_error($stmt));
    }

    return true;
}

function listar_alunos($conexao) {

    $sql = "SELECT id_aluno, nome, cpf, curso, login
    FROM alunos ORDER BY nome";

    return mysqli_query($conexao, $sql);
}

function buscar_aluno($conexao, $id_aluno) {

    $sql = "SELECT * FROM alunos WHERE id_aluno = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id_aluno);

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}

function atualizar_aluno($conexao, $id_aluno, $nome, $cpf, $curso, $login, $senha) {

    $cpf_md5 = md5($cpf);

    if ($senha != "") {

        $senha_md5 = md5($senha);

        $sql = "UPDATE alunos
        SET nome=?, cpf=?, curso=?, login=?, senha=?
        WHERE id_aluno=?";

        $stmt = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $nome,
            $cpf_md5,
            $curso,
            $login,
            $senha_md5,
            $id_aluno
        );

    } else {

        $sql = "UPDATE alunos
        SET nome=?, cpf=?, curso=?, login=?
        WHERE id_aluno=?";

        $stmt = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $nome,
            $cpf_md5,
            $curso,
            $login,
            $id_aluno
        );
    }

    return mysqli_stmt_execute($stmt);
}

function excluir_aluno($conexao, $id_aluno) {

    $sql = "DELETE FROM alunos WHERE id_aluno = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id_aluno);

    return mysqli_stmt_execute($stmt);
}


// FUNÇÕES PARA PROFESSORES

function gravar_professor($conexao, $nome, $cpf, $curso, $login, $senha) {

    $cpf_md5 = md5($cpf);
    $senha_md5 = md5($senha);

    $sql = "INSERT INTO professores
    (nome, cpf, curso, login, senha)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die("Erro ao preparar cadastro do professor: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nome,
        $cpf_md5,
        $curso,
        $login,
        $senha_md5
    );

    if (!mysqli_stmt_execute($stmt)) {
        die("Erro ao cadastrar professor: " . mysqli_stmt_error($stmt));
    }

    return true;
}

function listar_professores($conexao) {

    $sql = "SELECT id_professor, nome, cpf, curso, login
    FROM professores ORDER BY nome";

    return mysqli_query($conexao, $sql);
}

function buscar_professor($conexao, $id_professor) {

    $sql = "SELECT * FROM professores WHERE id_professor = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id_professor);

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}

function atualizar_professor($conexao, $id_professor, $nome, $cpf, $curso, $login, $senha) {

    $cpf_md5 = md5($cpf);

    if ($senha != "") {

        $senha_md5 = md5($senha);

        $sql = "UPDATE professores
        SET nome=?, cpf=?, curso=?, login=?, senha=?
        WHERE id_professor=?";

        $stmt = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $nome,
            $cpf_md5,
            $curso,
            $login,
            $senha_md5,
            $id_professor
        );

    } else {

        $sql = "UPDATE professores
        SET nome=?, cpf=?, curso=?, login=?
        WHERE id_professor=?";

        $stmt = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $nome,
            $cpf_md5,
            $curso,
            $login,
            $id_professor
        );
    }

    return mysqli_stmt_execute($stmt);
}

function excluir_professor($conexao, $id_professor) {

    $sql = "DELETE FROM professores WHERE id_professor = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id_professor);

    return mysqli_stmt_execute($stmt);
}


// FUNÇÕES PARA ENVIO DE FOTOS

function enviar_foto($arquivo, $pasta_destino) {

    if (!isset($arquivo)) {
        die("Erro: arquivo de foto não encontrado.");
    }

    if ($arquivo["error"] !== UPLOAD_ERR_OK) {

        switch ($arquivo["error"]) {

            case UPLOAD_ERR_NO_FILE:
                die("Erro: nenhuma foto foi selecionada.");

            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                die("Erro: a foto é muito grande.");

            default:
                die("Erro no envio da foto. Código: " . $arquivo["error"]);
        }
    }

    if ($arquivo["size"] > 2 * 1024 * 1024) {
        die("Erro: a foto deve ter no máximo 2 MB.");
    }

    $info = getimagesize($arquivo["tmp_name"]);

    if ($info === false) {
        die("Erro: o arquivo selecionado não é uma imagem válida.");
    }

    $permitidos = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    $tipo = $info["mime"];

    if (!isset($permitidos[$tipo])) {
        die("Erro: utilize uma foto JPG, PNG ou WEBP.");
    }

    if (!is_dir($pasta_destino)) {

        if (!mkdir($pasta_destino, 0775, true)) {
            die("Erro: não foi possível criar a pasta uploads.");
        }
    }

    if (!is_writable($pasta_destino)) {
        die("Erro: a pasta uploads não permite gravação.");
    }

    $nome = bin2hex(random_bytes(16)) . "." . $permitidos[$tipo];

    $destino = rtrim($pasta_destino, "/\\") . DIRECTORY_SEPARATOR . $nome;

    if (!move_uploaded_file($arquivo["tmp_name"], $destino)) {
        die("Erro: não foi possível salvar a foto na pasta uploads.");
    }

    return $nome;
}


// ATUALIZAR FOTOS

function atualizar_foto_aluno($conexao, $cpf_md5, $foto) {

    $sql = "UPDATE alunos SET foto = ? WHERE cpf = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die("Erro ao preparar foto do aluno: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($stmt, "ss", $foto, $cpf_md5);

    if (!mysqli_stmt_execute($stmt)) {
        die("Erro ao salvar foto do aluno: " . mysqli_stmt_error($stmt));
    }

    return mysqli_stmt_affected_rows($stmt) >= 0;
}

function atualizar_foto_professor($conexao, $cpf_md5, $foto) {

    $sql = "UPDATE professores SET foto = ? WHERE cpf = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die("Erro ao preparar foto do professor: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($stmt, "ss", $foto, $cpf_md5);

    if (!mysqli_stmt_execute($stmt)) {
        die("Erro ao salvar foto do professor: " . mysqli_stmt_error($stmt));
    }

    return mysqli_stmt_affected_rows($stmt) >= 0;
}


// LISTAR ALUNOS COM FOTO

function listar_alunos_com_foto($conexao) {

    $sql = "SELECT id_aluno, nome, cpf, curso, login, foto
    FROM alunos ORDER BY nome";

    return mysqli_query($conexao, $sql);
}


// LISTAR PROFESSORES COM FOTO

function listar_professores_com_foto($conexao) {

    $sql = "SELECT id_professor, nome, cpf, curso, login, foto
    FROM professores ORDER BY nome";

    return mysqli_query($conexao, $sql);
}

?>
