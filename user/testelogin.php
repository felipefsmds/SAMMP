<?php
if (!empty($_POST['username']) && !empty($_POST['password'])) {
    include_once('config.php');

    $user = $_POST['username'];
    $senha = $_POST['password'];

    // Prepared statement para segurança
    $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();

        // Comparando senha (texto puro - igual seu cadastro atual)
        if ($senha === $usuario['senha']) {
            // Login OK
            session_start();
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['usuario'] = $usuario['usuario'];

            header('Location: index.php');
            exit;
        } else {
            echo "<script>alert('Senha incorreta!');window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Usuário não encontrado!');window.location='login.php';</script>";
    }

    $stmt->close();
} else {
    header('Location: login.php');
    exit;
}
?>
