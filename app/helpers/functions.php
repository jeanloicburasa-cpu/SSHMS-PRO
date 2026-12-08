<?php
function redirect($url){ header("Location: " . BASE_URL . $url); exit; }
function isLoggedIn(){ return isset($_SESSION['user']); }
function csrf_token(){ if(empty($_SESSION['csrf_token'])){ $_SESSION['csrf_token']=bin2hex(random_bytes(32)); } return $_SESSION['csrf_token']; }
function csrf_field(){ return '<input type="hidden" name="csrf_token" value="'.htmlspecialchars(csrf_token(),ENT_QUOTES,'UTF-8').'">'; }
function verify_csrf(){ $a=$_SESSION['csrf_token']??''; $b=$_POST['csrf_token']??''; if($a===''||$b===''||!hash_equals($a,$b)){ http_response_code(419); exit('Invalid security token. Please go back and try again.'); } }
