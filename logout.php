<?php
/**
 * logout.php
 * Destroys session and redirects to login
 */
require_once 'classes/Auth.php';
$auth = new Auth();
$auth->logout();
