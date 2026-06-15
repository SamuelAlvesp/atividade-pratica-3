<?php
function alternarSeguir($seguidorId, $seguindoId) {
    global $con;
    if ($seguidorId == $seguindoId) return false;
    $check = mysqli_prepare($con, "SELECT id FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?");
    mysqli_stmt_bind_param($check, 'ii', $seguidorId, $seguindoId);
    mysqli_stmt_execute($check);
    $existe = mysqli_stmt_get_result($check)->fetch_assoc();
    if ($existe) {
        $del = mysqli_prepare($con, "DELETE FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?");
        mysqli_stmt_bind_param($del, 'ii', $seguidorId, $seguindoId);
        mysqli_stmt_execute($del);
        return false;
    } else {
        $ins = mysqli_prepare($con, "INSERT INTO seguidores (seguidor_id, seguindo_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($ins, 'ii', $seguidorId, $seguindoId);
        mysqli_stmt_execute($ins);
        return true;
    }
}

function jaSegue($seguidorId, $seguindoId) {
    global $con;
    $stmt = mysqli_prepare($con, "SELECT id FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $seguidorId, $seguindoId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt)->num_rows > 0;
}
?>