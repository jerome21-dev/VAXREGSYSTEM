<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$username = $_SESSION['username'] ?? null;

if (!$username) {
    echo json_encode(['success' => false, 'welcome_name' => 'User']);
    exit;
}

echo json_encode(['success' => true, 'welcome_name' => $username]);

