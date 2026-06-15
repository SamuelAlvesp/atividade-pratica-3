<?php
function criarPost($usuarioId, $conteudo) {
    global $con;
    $stmt = mysqli_prepare($con, "INSERT INTO posts (usuario_id, conteudo) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, 'is', $usuarioId, $conteudo);
    return mysqli_stmt_execute($stmt);
}

function buscarPostsFeed($meuId) {
    global $con;
    $sql = "SELECT p.*, u.nome, u.username, u.foto,
            (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id) as total_curtidas,
            (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id AND usuario_id = ?) as curtiu
            FROM posts p
            JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.usuario_id IN (SELECT seguindo_id FROM seguidores WHERE seguidor_id = ?) OR p.usuario_id = ?
            ORDER BY p.created_at DESC";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'iii', $meuId, $meuId, $meuId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

function buscarPostsPorUsuario($usuarioId, $visitanteId) {
    global $con;
    $sql = "SELECT p.*, u.nome, u.username, u.foto,
            (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id) as total_curtidas,
            (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id AND usuario_id = ?) as curtiu
            FROM posts p
            JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.usuario_id = ?
            ORDER BY p.created_at DESC";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $visitanteId, $usuarioId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}
?>