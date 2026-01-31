<?php
require "validation.php";
include_once __DIR__ . '/../config.php';
session_start();
$error = $_SESSION['error'] ?? [];
$old = $_SESSION['old'] ?? [];
$is_login = $_SESSION['is_login'] ?? 0;

unset($_SESSION['error']);
$action = $_POST['action'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'register') {

        $user = [
            'name' => trim($_POST['name']),
            'email' =>  trim($_POST['email']),
            'age' =>  trim($_POST['age']),
            'phone' =>  trim($_POST['phone']),
            'password' =>  trim($_POST['password'], PASSWORD_DEFAULT),
            'confirmPassword' =>  trim($_POST['confirmPassword'], PASSWORD_DEFAULT),
        ];
        $error = [];

        $error['name'] = validationName($user['name']);
        $error['email'] = validationEmail($user['email']);
        $error['age'] = validationAge($user['age']);
        $error['phone'] = validationPhone($user['phone']);
        $error['password'] = validationPassword($user['password'], $user['confirmPassword']);

        $filterError = array_filter($error);
        if (empty($filterError)) {
            storageData($user, "../database/users.json");
            $_SESSION['is_login'] = true;
            header('Location: /Zync/');
            exit;
        } else {
            $_SESSION['error'] = $error;
            $_SESSION['old'] = $user;
            header('Location: ' . BASE_URL . 'register.php');
            exit;
        }
    } elseif ($action === 'login') {
        $user = [
            'email' =>  trim($_POST['email']),
            'password' =>  trim($_POST['password']),
        ];
        $error = [];

        $error['email'] = validationLoginEmail($user['email'], "../database/users.json");
        $error['password'] = validationLoginPassword($user['email'], $user['password'], "../database/users.json");

        $filterError = array_filter($error);
        if (empty($filterError)) {
            header('Location: /Zync/');
            $_SESSION['is_login'] = true;
            exit;
        } else {
            $_SESSION['error'] = $error;
            $_SESSION['old'] = $user;
            header('Location: ' . BASE_URL . 'login.php');
            exit;
        }
    }
}
