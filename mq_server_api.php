#!/usr/bin/php
<?php
require_once "/opt/it490/path.inc";
require_once "/opt/it490/get_host_info.inc";
require_once "/opt/it490/rabbitMQLib.inc";

function handle_search($term,$limit=10,$offset=0){
  $url="https://itunes.apple.com/search?term=".urlencode($term)
     ."&media=music&limit=$limit&offset=$offset";
  $data=@file_get_contents($url);
  if(!$data) return ['status'=>'error','message'=>'API unreachable'];
  return json_decode($data,true);
}

function handle_artistDetails($id){
  $url="https://itunes.apple.com/lookup?id=$id&entity=album";
  return json_decode(file_get_contents($url),true);
}

function requestProcessor($req){
  switch($req['type'] ?? ''){
    case 'search': return handle_search($req['term'],$req['limit'],$req['offset']);
    case 'artistDetails': return handle_artistDetails($req['artistId']);
    default: return ['status'=>'error','message'=>'Unknown request'];
  }
}

$server=new rabbitMQServer("/opt/it490/testRabbitMQ.ini","testServer");
echo " [*] API worker ready on api_queue...\n";
$server->process_requests('requestProcessor');
