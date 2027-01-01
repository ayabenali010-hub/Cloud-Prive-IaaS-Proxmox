<?php
$DIR="/srv/partage";
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function taille($b){$u=['o','Ko','Mo','Go'];$i=0;while($b>=1024&&$i<3){$b/=1024;$i++;}return round($b,1).' '.$u[$i];}
$ok_dir=is_dir($DIR)&&is_writable($DIR);

if(isset($_GET['dl'])&&$ok_dir){
  $f=basename($_GET['dl']);$p="$DIR/$f";
  if(is_file($p)){header('Content-Type: application/octet-stream');header('Content-Disposition: attachment; filename="'.$f.'"');header('Content-Length: '.filesize($p));readfile($p);exit;}
}
if($_SERVER['REQUEST_METHOD']==='POST'&&$ok_dir){
  $msg="Action impossible.";$a=$_POST['action']??'';
  if($a==='upload'&&isset($_FILES['fichiers'])){
    $n=0;
    foreach($_FILES['fichiers']['name'] as $i=>$nom){
      $dest="$DIR/".basename($nom);
      if($_FILES['fichiers']['error'][$i]===UPLOAD_ERR_OK&&move_uploaded_file($_FILES['fichiers']['tmp_name'][$i],$dest)){@chmod($dest,0666);$n++;}
    }
    $msg="$n fichier(s) enregistré(s).";
  }
  if($a==='del'){
    $f=basename($_POST['nom']??'');
    if($f!==''&&is_file("$DIR/$f")&&@unlink("$DIR/$f"))$msg="Fichier $f supprimé.";
  }
  header("Location: index.php?m=".urlencode($msg));exit;
}
$m=$_GET['m']??'';
$fichiers=is_dir($DIR)?array_filter(array_diff(scandir($DIR),['.','..']),function($f)use($DIR){return is_file("$DIR/$f");}):[];
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>VM-Fichiers - Serveur de fichiers</title>
<style>
body{margin:0;font-family:"Segoe UI",Arial,sans-serif;background:#eef2f7;color:#1e293b}
header{background:linear-gradient(120deg,#047857,#0891b2);color:#fff;padding:26px 20px}
main{max-width:900px;margin:20px auto;background:#fff;padding:20px;border-radius:12px}
table{width:100%;border-collapse:collapse;margin-top:14px}
td{padding:9px 4px;border-top:1px solid #e2e8f0}
button{padding:8px 14px;border:0;border-radius:8px;background:#10b981;color:#fff;cursor:pointer}
.del{background:#ef4444}
</style></head><body>
<header><h1>VM-Fichiers : serveur de fichiers</h1>
<p><?=count($fichiers)?> fichier(s) &bull; Espace libre : <?=taille((float)@disk_free_space($DIR))?> &bull; Windows : \\192.168.78.53\partage</p></header>
<main>
<?php if($m):?><p><b><?=h($m)?></b></p><?php endif;?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="upload"><input type="file" name="fichiers[]" multiple required> <button>Envoyer</button></form>
<table><?php foreach($fichiers as $f):?>
<tr><td><a href="?dl=<?=urlencode($f)?>"><?=h($f)?></a></td><td><?=taille(filesize("$DIR/$f"))?></td><td><?=date('d/m/Y H:i',filemtime("$DIR/$f"))?></td>
<td><form method="post" onsubmit="return confirm('Supprimer ce fichier ?')"><input type="hidden" name="action" value="del"><input type="hidden" name="nom" value="<?=h($f)?>"><button class="del">Supprimer</button></form></td></tr>
<?php endforeach;?></table>
</main></body></html>
