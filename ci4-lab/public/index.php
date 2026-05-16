<?php
session_start();

if (!function_exists('csrf_field')) {
    function csrf_field() {
        if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
        return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
    }
}

if (!function_exists('esc')) {
    function esc($str) {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('view')) {
    function view($file, $data = []) {
        extract($data);
        ob_start();
        include __DIR__.'/../app/Views/'.$file.'.php';
        return ob_get_clean();
    }
}

$act = $_GET['act'] ?? 'form';

if ($act == 'form') {
    echo view('form_page');
}

if ($act == 'submit') {
    if ($_POST['csrf'] !== $_SESSION['csrf']) {
        die("403 Forbidden — CSRF Protection Working");
    }
    $input = $_POST['user_input'] ?? '';
    echo view('result_page', ['user_input' => $input]);
}