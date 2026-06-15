<?php
function executarSeguir() {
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
    $seguindo_id = isset($_POST['seguindo_id']) ? (int)$_POST['seguindo_id'] : 0;
    if ($seguindo_id <= 0) {
        echo json_encode(['erro' => 'ID inválido']);
        return;
    }
    $seguidor_id = $_SESSION['usuario_id'];
    if ($seguidor_id == $seguindo_id) {
        echo json_encode(['erro' => 'Não pode seguir a si mesmo']);
        return;
    }
    $segue = alternarSeguir($seguidor_id, $seguindo_id);
    echo json_encode(['segue' => $segue]);
}
?>