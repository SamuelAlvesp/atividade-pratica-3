<?php
function alternarCurtida($usuarioId, $postId) {
    global $con;
    $check = mysqli_prepare($con, "SELECT id FROM curtidas WHERE usuario_id = ? AND post_id = ?");
    mysqli_stmt_bind_param($check, 'ii', $usuarioId, $postId);
    mysqli_stmt_execute($check);
    $existe = mysqli_stmt_get_result($check)->fetch_assoc();
    if ($existe) {
        $del = mysqli_prepare($con, "DELETE FROM curtidas WHERE usuario_id = ? AND post_id = ?");
        mysqli_stmt_bind_param($del, 'ii', $usuarioId, $postId);
        mysqli_stmt_execute($del);
        return false;
    } else {
        $ins = mysqli_prepare($con, "INSERT INTO curtidas (usuario_id, post_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($ins, 'ii', $usuarioId, $postId);
        mysqli_stmt_execute($ins);
        return true;
    }
}

function contarCurtidasPost($postId) {
    global $con;
    $stmt = mysqli_prepare($con, "SELECT COUNT(*) as total FROM curtidas WHERE post_id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $postId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt)->fetch_assoc()['total'];
}
?>