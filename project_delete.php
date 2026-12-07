<?php
/** project_delete.php - DELETE one child record (the parent client stays). */
require_once 'config/dbconfig.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_once 'includes/record_search.php';
require_login();   // not logged in -> redirected to login.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');

$clientId = (int) ($_POST['client_id'] ?? 0);
$listUrl = search_url('projects.php', search_term($_POST['q'] ?? null), ['client_id' => $clientId]);
$stmt = $pdo->prepare('DELETE FROM projects WHERE project_id = :id AND client_id = :client_id');
$stmt->execute([':id' => (int) ($_POST['project_id'] ?? 0), ':client_id' => $clientId]);
$stmt->rowCount() > 0 ? redirect($listUrl, 'success', 'Project deleted.')
                      : redirect($listUrl, 'error', 'Project not found.');
