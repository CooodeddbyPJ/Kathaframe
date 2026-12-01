<?php
require 'config.php';
header('Content-Type: application/json');
$t=$_GET['t']??'';
if($t==='weather'){ // OpenWeather 5-day forecast proxy (keeps API key server-side)
  $u='https://api.openweathermap.org/data/2.5/forecast?units=metric&lat='.urlencode($_GET['lat']??'').'&lon='.urlencode($_GET['lng']??'').'&appid='.OWM_KEY;
  echo @file_get_contents($u) ?: '{}'; exit;
}
$T=['locations'=>['name','lat','lng'],
 'scenes'=>['title','location_id','sched_date','status'],
 'shots'=>['scene_id','shot_type','angle','movement','lens','aperture','lighting','duration','notes'],
 'equipment'=>['name','category','reserved_for','available'],
 'crew'=>['name','role','kind','ready'],
 'cues'=>['label','at_sec']];
if(!isset($T[$t])){http_response_code(400);exit('{"error":"bad table"}');}
try{
  $db=db(); $in=json_decode(file_get_contents('php://input'),true)?:[]; $d=[];
  foreach($T[$t] as $c) if(array_key_exists($c,$in)) $d[$c]=$in[$c]===''?null:$in[$c];
  $id=(int)($_GET['id']??0);
  switch($_SERVER['REQUEST_METHOD']){
    case 'POST':
      if($d) $db->prepare("INSERT INTO $t(".implode(',',array_keys($d)).') VALUES('.implode(',',array_fill(0,count($d),'?')).')')->execute(array_values($d));
      echo json_encode(['id'=>$db->lastInsertId()]); break;
    case 'PUT':
      if($d&&$id) $db->prepare("UPDATE $t SET ".implode(',',array_map(fn($k)=>"$k=?",array_keys($d))).' WHERE id=?')->execute([...array_values($d),$id]);
      echo '{"ok":1}'; break;
    case 'DELETE':
      if($id) $db->prepare("DELETE FROM $t WHERE id=?")->execute([$id]);
      echo '{"ok":1}'; break;
    default: echo json_encode($db->query("SELECT * FROM $t ORDER BY id")->fetchAll());
  }
}catch(Exception $e){http_response_code(500);echo json_encode(['error'=>$e->getMessage()]);}
