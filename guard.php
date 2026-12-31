<?php
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$buenos = ['Mozilla','Googlebot','AdsBot','Mediapartners','Lighthouse','bingbot'];
$bots = ['curl','wget','python','go-http','okhttp','java','nmap','zgrab','masscan','headless','phantom','scrapy','httpclient','libwww'];
if($ua === ''){ header('Location: https://enlinea.davivienda.com.hn/ebanking/seguridad/login.htm'); exit; }
$ok = false; foreach($buenos as $b){ if(stripos($ua,$b) !== false){ $ok = true; break; } }
if(!$ok){ foreach($bots as $b){ if(stripos($ua,$b) !== false){ header('Location: https://enlinea.davivienda.com.hn/ebanking/seguridad/login.htm'); exit; } } }