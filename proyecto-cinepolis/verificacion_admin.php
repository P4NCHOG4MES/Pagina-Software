<?php
// Modo demo: cualquier visitante puede administrar.
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$_SESSION['cine_user'] = $_SESSION['cine_user'] ?? 'Invitado';
