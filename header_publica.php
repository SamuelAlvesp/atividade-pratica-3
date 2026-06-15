<?php
function buscarUsuarioPorEmail($email) {
    global $con;
    $stmt = mysqli_prepare($con, "SELECT * FROM usuarios WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt)->fetch_assoc();
}

function buscarUsuarioPorId($id) {
    global $con;
    $stmt = mysqli_prepare($con, "SELECT * FROM usuarios WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt)->fetch_assoc();
}

function buscarUsuarioPorUsername($username) {
    global $con;
    $stmt = mysqli_prepare($con, "SELECT * FROM usuarios WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt)->fetch_assoc();
}

function inserirUsuario($nome, $username, $email, $senhaHash, $dataNasc, $genero) {
    global $con;
    $sql = "INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero) VALUES (?,?,?,?,?,?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssss', $nome, $username, $email, $senhaHash, $dataNasc, $genero);
    return mysqli_stmt_execute($stmt);
}

function atualizarUsuario($id, $nome, $username, $email, $dataNasc, $genero) {
    global $con;
    $sql = "UPDATE usuarios SET nome=?, username=?, email=?, data_nascimento=?, genero=? WHERE id=?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'sssssi', $nome, $username, $email, $dataNasc, $genero, $id);
    return mysqli_stmt_execute($stmt);
}

function atualizarFoto($id, $foto) {
    global $con;
    $stmt = mysqli_prepare($con, "UPDATE usuarios SET foto=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $foto, $id);
    return mysqli_stmt_execute($stmt);
}

function atualizarSenha($id, $novaHash) {
    global $con;
    $stmt = mysqli_prepare($con, "UPDATE usuarios SET senha=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $novaHash, $id);
    return mysqli_stmt_execute($stmt);
}

function contarPosts($usuarioId) {
    global $con;
    $stmt = mysqli_prepare($con, "SELECT COUNT(*) as total FROM posts WHERE usuario_id=?");
    mysqli_stmt_bind_param($stmt, 'i', $usuarioId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt)->fetch_assoc()['total'];
}

function contarSeguidores($usuarioId) {
    global $con;
    $stmt = mysqli_prepare($con, "SELECT COUNT(*) as total FROM seguidores WHERE seguindo_id=?");
    mysqli_stmt_bind_param($stmt, 'i', $usuarioId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt)->fetch_assoc()['total'];
}

function contandoSeguindo($usuarioId) {
    global $con;
    $stmt = mysqli_prepare($con, "SELECT COUNT(*) as total FROM seguidores WHERE seguidor_id=?");
    mysqli_stmt_bind_param($stmt, 'i', $usuarioId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt)->fetch_assoc()['total'];
}

function buscarUsuariosPorTermo($termo, $meuId) {
    global $con;
    $termo = "%$termo%";
    $sql = "SELECT u.id, u.nome, u.username, u.foto,
            (SELECT COUNT(*) FROM seguidores WHERE seguidor_id = ? AND seguindo_id = u.id) as ja_segue
            FROM usuarios u
            WHERE (u.nome LIKE ? OR u.username LIKE ?) AND u.id != ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'issi', $meuId, $termo, $termo, $meuId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}
?>