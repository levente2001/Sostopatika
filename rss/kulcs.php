<?php
// Optional adapter for a PHP-capable existing hosting provider.
$feeds = ['magazine'=>'https://kulcspatikak.hu/rss_akcioslap_xml.php','blog'=>'https://kulcspatikak.hu/rss_magazin_xml.php'];
$kind = $_GET['kind'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !is_string($kind) || !isset($feeds[$kind])) { http_response_code(400); exit; }
$base = 'https://sostogyogyszertar.hu/';
$ch = curl_init($feeds[$kind]);
curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_TIMEOUT=>8,CURLOPT_REFERER=>$base,CURLOPT_HTTPHEADER=>['Accept: application/rss+xml, application/xml, text/xml']]);
$data = curl_exec($ch); $code = curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
if ($code !== 200 || !is_string($data) || strlen($data)>2000000 || !preg_match('/<rss[\s>]/i',$data)) {http_response_code(502);exit('Feed unavailable');}
header('Content-Type: application/xml; charset=utf-8');header('X-Content-Type-Options: nosniff');header('Cache-Control: public, max-age=60, must-revalidate');echo $data;
