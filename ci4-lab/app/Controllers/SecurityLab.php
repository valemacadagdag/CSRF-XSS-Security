<?php
namespace App\Controllers;
class SecurityLab {
    public function index() {
        return view('form_page');
    }
    public function submitForm() {
        $input = $_POST['user_input'] ?? '';
        return view('result_page', ['user_input' => $input]);
    }
}
