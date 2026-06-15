<?php
function executarLogin() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $usuario = buscarUsuarioPorEmail($email);
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_username'] = $usuario['username'];
            header('Location: index.php?rota=feed');
            exit;
        } else {
            $erro = "E-mail ou senha inválidos.";
        }
    }
    require_once 'views/login.php';
}

function executarCadastro() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nome = $_POST['nome'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $confirmar = $_POST['confirmar'];
        $dataNasc = $_POST['data_nascimento'];
        $genero = $_POST['genero'];
        $erros = [];

        if (empty($nome) || empty($username) || empty($email) || empty($senha) || empty($confirmar) || empty($dataNasc) || empty($genero)) {
            $erros[] = "Preencha todos os campos.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = "E-mail inválido.";
        }
        if (strlen($senha) < 6 || !preg_match('/[A-Z]/', $senha) || !preg_match('/\d/', $senha)) {
            $erros[] = "Senha: mínimo 6 caracteres, 1 maiúscula e 1 número.";
        }
        if ($senha != $confirmar) {
            $erros[] = "Senhas não conferem.";
        }
        if (buscarUsuarioPorEmail($email)) {
            $erros[] = "E-mail já cadastrado.";
        }
        if (buscarUsuarioPorUsername($username)) {
            $erros[] = "Username já existe.";
        }

        if (empty($erros)) {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            if (inserirUsuario($nome, $username, $email, $senhaHash, $dataNasc, $genero)) {
                header('Location: index.php?rota=login');
                exit;
            } else {
                $erros[] = "Erro ao cadastrar. Tente novamente.";
            }
        }
    }
    require_once 'views/cadastro.php';
}

function executarLogout() {
    session_destroy();
    header('Location: index.php?rota=login');
    exit;
}
?>