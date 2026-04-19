<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// остальной код...
session_start();
include 'view/layouts/Template.php';
Template::view('secret');