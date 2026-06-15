<?php
function executarCurtir() {
    header('Content-Type: application/json');
    if (!isset($_SESSION['usuario_id'])) {
        http_response_code(401);
        echo json_encode(['erro' => 'Não autenticado']);
        return;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['erro' => 'Método não permitido']);
        return;
    }
    $postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
    if ($postId <= 0) {
        echo json_encode(['erro' => 'ID inválido']);
        return;
    }
    $usuarioId = $_SESSION['usuario_id'];
    $curtiu = alternarCurtida($usuarioId, $postId);
    $total = contarCurtidasPost($postId);
    echo json_encode(['curtiu' => $curtiu, 'total' => $total]);
}
?>