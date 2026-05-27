<?php
function verificarLogros($conn, $usuario_id) {
    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM progreso WHERE usuario_id=$usuario_id AND completado=1");
    $fila = mysqli_fetch_assoc($res);
    $total = $fila['total'];

    $metas = [
        1  => ['logro_id' => 1, 'recompensa_id' => 1],
        3  => ['logro_id' => 2, 'recompensa_id' => 2],
        5  => ['logro_id' => 3, 'recompensa_id' => 3],
        13 => ['logro_id' => 4, 'recompensa_id' => 4],
    ];

    if(isset($metas[$total])) {
        $logro_id      = $metas[$total]['logro_id'];
        $recompensa_id = $metas[$total]['recompensa_id'];

        $check = mysqli_query($conn, "SELECT id FROM usuario_logros WHERE usuario_id=$usuario_id AND logro_id=$logro_id");
        if(mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO usuario_logros(usuario_id, logro_id) VALUES($usuario_id, $logro_id)");
            mysqli_query($conn, "INSERT INTO usuario_recompensas(usuario_id, recompensa_id) VALUES($usuario_id, $recompensa_id)");

            $res_logro = mysqli_query($conn, "SELECT recompensa_xp FROM logros WHERE id=$logro_id");
            $logro = mysqli_fetch_assoc($res_logro);

            $res_rec = mysqli_query($conn, "SELECT monedas FROM recompensas WHERE id=$recompensa_id");
            $recompensa = mysqli_fetch_assoc($res_rec);

            mysqli_query($conn, "UPDATE usuarios SET xp=xp+{$logro['recompensa_xp']}, monedas=monedas+{$recompensa['monedas']} WHERE id=$usuario_id");

            return ['logro_id' => $logro_id, 'recompensa_id' => $recompensa_id];
        }
    }
    return null;
}
?>