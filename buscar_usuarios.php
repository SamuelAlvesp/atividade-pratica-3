<?php
function executarMeuPerfil() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: index.php?rota=login');
        exit;
    }
    $usuario = buscarUsuarioPorId($_SESSION['usuario_id']);
    $totalPosts = contarPosts($usuario['id']);
    $totalSeguidores = contarSeguidores($usuario['id']);
    $totalSeguindo = contandoSeguindo($usuario['id']);
    require_once 'views/perfil.php';
}

function executarAtualizarPerfil() {
    if (!isset($_SESSION['usuario_id'])) return;
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

    $id = $_SESSION['usuario_id'];
    $nome = trim($_POST['nome']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $dataNasc = $_POST['data_nascimento'];
    $genero = $_POST['genero'];

    $erros = [];
    if (empty($nome) || empty($username) || empty($email) || empty($dataNasc) || empty($genero)) {
        $erros[] = "Todos os campos são obrigatórios.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "E-mail inválido.";
    }
    $usuarioEmail = buscarUsuarioPorEmail($email);
    if ($usuarioEmail && $usuarioEmail['id'] != $id) {
        $erros[] = "Este e-mail já está em uso.";
    }
    $usuarioUsername = buscarUsuarioPorUsername($username);
    if ($usuarioUsername && $usuarioUsername['id'] != $id) {
        $erros[] = "Este nome de usuário já está em uso.";
    }
    if (empty($erros)) {
        if (atualizarUsuario($id, $nome, $username, $email, $dataNasc, $genero)) {
            $_SESSION['sucesso_perfil'] = "Perfil atualizado!";
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_username'] = $username;
        } else {
            $_SESSION['erro_perfil'] = "Erro ao salvar.";
        }
    } else {
        $_SESSION['erro_perfil'] = implode(" ", $erros);
    }
    header('Location: index.php?rota=perfil');
    exit;
}

function executarTrocarSenha() {
    if (!isset($_SESSION['usuario_id'])) return;
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

    $id = $_SESSION['usuario_id'];
    $atual = $_POST['senha_atual'];
    $nova = $_POST['nova_senha'];
    $confirmar = $_POST['confirmar_senha'];
    $usuario = buscarUsuarioPorId($id);

    if (!password_verify($atual, $usuario['senha'])) {
        $_SESSION['erro_senha'] = "Senha atual incorreta.";
    } elseif (strlen($nova) < 6 || !preg_match('/[A-Z]/', $nova) || !preg_match('/\d/', $nova)) {
        $_SESSION['erro_senha'] = "Nova senha inválida (mín. 6 caracteres, 1 maiúscula e 1 número).";
    } elseif ($nova !== $confirmar) {
        $_SESSION['erro_senha'] = "Confirmação não coincide.";
    } else {
        $novaHash = password_hash($nova, PASSWORD_DEFAULT);
        if (atualizarSenha($id, $novaHash)) {
            $_SESSION['sucesso_senha'] = "Senha alterada!";
        } else {
            $_SESSION['erro_senha'] = "Erro ao alterar.";
        }
    }
    header('Location: index.php?rota=perfil');
    exit;
}

function executarUploadFoto() {
    if (!isset($_SESSION['usuario_id'])) return;
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

    $id = $_SESSION['usuario_id'];
    $arquivo = $_FILES['foto'];
    $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    $extensoes = ['jpg', 'jpeg', 'png'];

    if (!in_array($ext, $extensoes)) {
        $_SESSION['erro_foto'] = "Formato inválido. Use JPG, JPEG ou PNG.";
    } else {
        $nomeUnico = uniqid() . '.' . $ext;
        $destino = 'assets/uploads/' . $nomeUnico;
        if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
            $usuario = buscarUsuarioPorId($id);
            if ($usuario['foto'] != 'padrao.png' && file_exists('assets/uploads/' . $usuario['foto'])) {
                unlink('assets/uploads/' . $usuario['foto']);
            }
            atualizarFoto($id, $nomeUnico);
            $_SESSION['sucesso_foto'] = "Foto atualizada!";
        } else {
            $_SESSION['erro_foto'] = "Falha no upload.";
        }
    }
    header('Location: index.php?rota=perfil');
    exit;
}

function executarBuscarUsuarios() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: index.php?rota=login');
        exit;
    }
    $termo = '';
    $resultados = [];
    if (isset($_GET['q']) && trim($_GET['q']) !== '') {
        $termo = htmlspecialchars(trim($_GET['q']));
        $resultados = buscarUsuariosPorTermo($termo, $_SESSION['usuario_id']);
    }
    require_once 'views/buscar_usuarios.php';
}

function executarPerfilUsuario($id) {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: index.php?rota=login');
        exit;
    }
    $usuarioVisitado = buscarUsuarioPorId($id);
    if (!$usuarioVisitado) {
        header('Location: index.php?rota=feed');
        exit;
    }
    $logadoId = $_SESSION['usuario_id'];
    $posts = buscarPostsPorUsuario($id, $logadoId);
    $totalPosts = contarPosts($id);
    $totalSeguidores = contarSeguidores($id);
    $totalSeguindo = contandoSeguindo($id);
    $jaSegue = jaSegue($logadoId, $id);
    require_once 'views/usuario.php';
}
?>