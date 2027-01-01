<?php
mysqli_report(MYSQLI_REPORT_OFF);
$DB_HOST="192.168.78.52"; $DB_USER="wafae"; $DB_PASS="CHANGER_MOT_DE_PASSE"; $DB_NAME="projet_db";
$FS_HOST="192.168.78.53"; $DIR="/mnt/partage";

function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function latence($ip,$port){$t=microtime(true);$s=@fsockopen($ip,$port,$en,$es,1.5);if(!$s)return false;fclose($s);return max(1,round((microtime(true)-$t)*1000));}
function taille($b){$u=['o','Ko','Mo','Go'];$i=0;while($b>=1024&&$i<3){$b/=1024;$i++;}return round($b,1).' '.$u[$i];}
function badge($ok){return $ok?'<span class="badge on">EN LIGNE</span>':'<span class="badge off">HORS LIGNE</span>';}

$lat_db=latence($DB_HOST,3306);
$lat_fs=latence($FS_HOST,445);
$db=null;$db_ok=false;
if($lat_db!==false){$db=mysqli_init();$db->options(MYSQLI_OPT_CONNECT_TIMEOUT,2);$db_ok=@$db->real_connect($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME);}
$mounted=($lat_fs!==false)&&strpos((string)@file_get_contents('/proc/mounts')," $DIR ")!==false;

if(isset($_GET['dl'])&&$mounted){
  $f=basename($_GET['dl']);$p="$DIR/$f";
  if(is_file($p)){header('Content-Type: application/octet-stream');header('Content-Disposition: attachment; filename="'.$f.'"');header('Content-Length: '.filesize($p));readfile($p);exit;}
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  $msg="Action impossible : service indisponible.";$t="err";$a=$_POST['action']??'';
  if($a==='add'&&$db_ok){
    $nom=trim($_POST['nom']??'');
    if($nom!==''){$st=$db->prepare("INSERT INTO clients (nom) VALUES (?)");$st->bind_param("s",$nom);$st->execute();$msg="Client ".$nom." enregistré sur VM-DB.";$t="ok";}
  }
  if($a==='del'&&$db_ok){
    $id=(int)($_POST['id']??0);$st=$db->prepare("DELETE FROM clients WHERE id=?");$st->bind_param("i",$id);$st->execute();$msg="Client supprimé de la base.";$t="ok";
  }
  if($a==='upload'&&$mounted){
    if(isset($_FILES['fichier'])&&$_FILES['fichier']['error']===UPLOAD_ERR_OK){
      $n=basename($_FILES['fichier']['name']);
      if(move_uploaded_file($_FILES['fichier']['tmp_name'],"$DIR/$n")){$msg="Fichier ".$n." enregistré sur VM-Fichiers.";$t="ok";}else{$msg="Échec de l'enregistrement.";}
    }else{$msg="Fichier refusé (2 Mo maximum par défaut).";}
  }
  header("Location: index.php?t=".$t."&m=".urlencode($msg));exit;
}

$m=$_GET['m']??'';$mt=($_GET['t']??'ok')==='ok'?'ok':'err';
$version='-';$liste=[];
if($db_ok){$version=$db->server_info;$r=$db->query("SELECT id,nom FROM clients ORDER BY id DESC");while($r&&($row=$r->fetch_assoc()))$liste[]=$row;}
$fichiers=[];$libre=0;
if($mounted){
  foreach(array_diff(scandir($DIR),['.','..']) as $f){$p="$DIR/$f";if(is_file($p))$fichiers[]=['n'=>$f,'s'=>filesize($p),'d'=>filemtime($p)];}
  usort($fichiers,function($x,$y){return $y['d']<=>$x['d'];});
  $libre=(float)@disk_free_space($DIR);
}
$nb_ok=1+($db_ok?1:0)+($mounted?1:0);
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cloud privé IaaS - Tableau de bord</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:"Segoe UI",Arial,sans-serif;background:#eef2f7;color:#1e293b}
header{background:linear-gradient(120deg,#1e3a8a,#7c3aed);color:#fff;padding:26px 20px}
.wrap{max-width:1100px;margin:auto;padding:0 20px}
.grid{display:grid;gap:16px;margin-top:16px;grid-template-columns:repeat(auto-fit,minmax(300px,1fr))}
.card{background:#fff;border-radius:12px;padding:18px;box-shadow:0 4px 14px #0f172a14;border-top:5px solid var(--c,#64748b)}
.card h3{margin-top:0;color:var(--c)}
.badge{padding:3px 10px;border-radius:12px;font-size:11px;font-weight:700;color:#fff}
.on{background:#10b981}.off{background:#ef4444}
input[type=text]{padding:9px;border:1px solid #cbd5e1;border-radius:8px}
button{padding:8px 14px;border:0;border-radius:8px;background:var(--c);color:#fff;font-weight:600;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:12px}
td{padding:8px 4px;border-top:1px solid #e2e8f0}
.msg{padding:12px;border-radius:10px;margin-top:16px}
.msg.ok{background:#d1fae5}.msg.err{background:#fee2e2}
</style></head><body>
<header><div class="wrap">
  <h1>Cloud privé IaaS : tableau de bord</h1>
  <p>Services en ligne : <b><?=$nb_ok?>/3</b> &bull; Clients : <?=count($liste)?> &bull; Fichiers : <?=count($fichiers)?> &bull; Espace libre : <?=$mounted?taille($libre):'-'?></p>
</div></header>
<div class="wrap">
<?php if($m):?><div class="msg <?=$mt?>"><?=h($m)?></div><?php endif;?>
<div class="grid">
  <div class="card" style="--c:#2563eb"><h3>VM-Web</h3><p>Apache + PHP<br>192.168.78.51</p><?=badge(true)?></div>
  <div class="card" style="--c:#f59e0b"><h3>VM-DB</h3><p>MariaDB <?=h($version)?><br><?=h($DB_HOST)?> (<?=$lat_db!==false?$lat_db.' ms':'-'?>)</p><?=badge($db_ok)?></div>
  <div class="card" style="--c:#10b981"><h3>VM-Fichiers</h3><p>Samba<br><?=h($FS_HOST)?> (<?=$lat_fs!==false?$lat_fs.' ms':'-'?>)</p><?=badge($mounted)?></div>
</div>
<div class="grid">
  <div class="card" style="--c:#f59e0b"><h3>Clients (stockés sur VM-DB)</h3>
    <form method="post"><input type="hidden" name="action" value="add"><input type="text" name="nom" placeholder="Nom du client" maxlength="50" required> <button>Ajouter</button></form>
    <?php if(!$db_ok):?><p>Base de données inaccessible.</p><?php else:?>
    <table><?php foreach($liste as $c):?><tr><td>#<?=h($c['id'])?></td><td><?=h($c['nom'])?></td>
      <td><form method="post"><input type="hidden" name="action" value="del"><input type="hidden" name="id" value="<?=h($c['id'])?>"><button>Supprimer</button></form></td></tr>
    <?php endforeach;?></table><?php endif;?>
  </div>
  <div class="card" style="--c:#10b981"><h3>Fichiers (stockés sur VM-Fichiers)</h3>
    <form method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="upload"><input type="file" name="fichier" required> <button>Envoyer</button></form>
    <?php if(!$mounted):?><p>Partage indisponible.</p><?php else:?>
    <table><?php foreach($fichiers as $f):?><tr><td><a href="?dl=<?=urlencode($f['n'])?>"><?=h($f['n'])?></a></td><td><?=taille($f['s'])?></td><td><?=date('d/m H:i',$f['d'])?></td></tr>
    <?php endforeach;?></table><?php endif;?>
  </div>
</div>
</div></body></html>
