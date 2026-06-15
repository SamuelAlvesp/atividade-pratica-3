<?php
session_start();
require_once 'config/banco.php';
require_once 'models/usuarioModel.php';
require_once 'models/postModel.php';
require_once 'models/curtidaModel.php';
require_once 'models/seguidorModel.php';

$rota = $_GET['rota'] ?? 'login';

switch ($rota) {
    case 'login':
        require_once 'controllers/autenticacaoController.php';
        executarLogin();
        break;
    case 'cadastro':
        require_once 'controllers/autenticacaoController.php';
        executarCadastro();
        break;
    case 'logout':
        require_once 'controllers/autenticacaoController.php';
        executarLogout();
        break;
    case 'feed':
        require_once 'controllers/postController.php';
        executarFeed();
        break;
    case 'criar_post':
        require_once 'controllers/postController.php';
        executarCriarPost();
        break;
    case 'curtir':
        require_once 'controllers/curtidaController.php';
        executarCurtir();
        break;
    case 'seguir':
        require_once 'controllers/seguidorController.php';
        executarSeguir();
        break;
    case 'perfil':
        require_once 'controllers/usuarioController.php';
        executarMeuPerfil();
        break;
    case 'atualizar_perfil':
        require_once 'controllers/usuarioController.php';
        executarAtualizarPerfil();
        break;
    case 'trocar_senha':
        require_once 'controllers/usuarioController.php';
        executarTrocarSenha();
        break;
    case 'upload_foto':
        require_once 'controllers/usuarioController.php';
        executarUploadFoto();
        break;
    case 'buscar_usuarios':
        require_once 'controllers/usuarioController.php';
        executarBuscarUsuarios();
        break;
    case 'usuario':
        require_once 'controllers/usuarioController.php';
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        executarPerfilUsuario($id);
        break;
    default:
        http_response_code(404);
        echo 'Página não encontrada.';
}
?>