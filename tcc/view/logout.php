<?php
// Logout: limpa sessão, remove cookie de sessão e redireciona para a home
require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Limpa todas as variáveis de sessão
$_SESSION = [];

// Se estiver usando cookies de sessão, expira o cookie
if (ini_get("session.use_cookies")) {
	$params = session_get_cookie_params();
	setcookie(session_name(), '', time() - 42000,
		$params['path'], $params['domain'], $params['secure'], $params['httponly']
	);
}

// Destroi a sessão
session_destroy();

// Redireciona para a página inicial do projeto (BASE_URL definido em config.php)
header('Location: ' . rtrim(BASE_URL, '/') . '/index.php');
exit;
