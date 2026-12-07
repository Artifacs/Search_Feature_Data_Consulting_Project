<?php
/** project_update.php - UPDATE a child record. */
require_once 'config/dbconfig.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_once 'includes/record_search.php';
require_login();   // not logged in -> redirected to login.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');

$id = (int) ($_POST['project_id'] ?? 0);
$clientId = (int) ($_POST['client_id'] ?? 0);
$search = search_term($_POST['q'] ?? null);
$listUrl = search_url('projects.php', $search, ['client_id' => $clientId]);
$editUrl = search_url('project_edit.php', $search, ['id' => $id]);
[$d, $err] = validateProject($_POST);
if ($err) { $_SESSION['errors'] = $err; $_SESSION['project_edit_fields'][$id] = $d; redirect($editUrl); }

$editorColumn = editor_column($pdo, 'projects');
$stmt = $pdo->prepare("UPDATE projects SET project_name = :project_name, service_type = :service_type, status = :status,
                              budget = :budget, start_date = :start_date, deadline = :deadline,
                              $editorColumn = :last_updated_by, last_updated = NOW()   -- WHO + WHEN
                       WHERE project_id = :project_id AND client_id = :client_id");
$d['project_id'] = $id;
$d['client_id'] = $clientId;
$d['last_updated_by'] = current_user_id();
$stmt->execute($d);
if ($stmt->rowCount() === 0) {
    $exists = $pdo->prepare('SELECT 1 FROM projects WHERE project_id = ? AND client_id = ?');
    $exists->execute([$id, $clientId]);
    if (!$exists->fetchColumn()) {
        redirect($listUrl, 'error', 'Project not found.');
    }
}
redirect($listUrl, 'success', 'Project updated.');
