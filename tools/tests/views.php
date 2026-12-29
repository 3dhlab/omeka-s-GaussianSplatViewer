<?php
require dirname(__DIR__, 2).'/src/Viewpoints.php';
use GaussianSplatViewer\Viewpoints;
$v=['position'=>[0,0,3],'up'=>[0,1,0],'forward'=>[0,0,-2],'fov'=>60,'distance'=>3];
if (Viewpoints::validate([$v])[0]['forward'][2]!==-1.0) throw new Exception();
foreach([['up'=>[0,0,1]],['forward'=>[0,0,0]],['position'=>[0,1]],['distance'=>0],['fov'=>180],['label'=>[]],['position'=>[0,INF,1]]] as $x){
 try{Viewpoints::validate([$x+$v]);throw new Exception();}catch(InvalidArgumentException $e){}
}
echo "Camera validation passed\n";
