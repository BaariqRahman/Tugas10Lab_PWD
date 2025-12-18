<?php
require_once "../Classes/Auth.php";

$auth = new Auth();
$auth->login($_POST['username'], $_POST['password']);
