<?php
require_once __DIR__.'/config.php';header('Content-Type: application/json; charset=utf-8');
$event=$_POST['event']??'';$partner=(int)($_POST['partner']??0);if(!in_array($event,['booking_click'],true)){http_response_code(400);echo json_encode(['ok'=>false]);exit;}track($event,$partner?:null);echo json_encode(['ok'=>true]);
