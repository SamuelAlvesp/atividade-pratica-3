<?php
function executarFeed() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: index.php?rota=login');
        exit;
    }
    $usuarioId = $_SESSION['usuario_id'];
    $usuario = buscarUsuarioPorId($usuarioId);
    $posts = buscarPostsFeed($usuarioId);
    require_once 'views/feed.php';
}

function executarCriarPost() {
    if (!isset($_SESSION['usuario_id'])) return;
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['conteudo'])) {
        $conteudo = trim($_POST['conteudo']);
        criarPost($_SESSION['usuario_id'], $conteudo);
    }
    header('Location: index.php?rota=feed');
}
?>