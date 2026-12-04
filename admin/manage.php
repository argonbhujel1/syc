<?php
require __DIR__.'/_init.php';
$schemas=[
'players'=>['title'=>'Players','fields'=>['name'=>'text','position'=>'text','shirt_number'=>'number','photo'=>'url','active'=>'checkbox']],
'matches'=>['title'=>'Fixtures & results','fields'=>['opponent'=>'text','competition'=>'text','match_date'=>'datetime-local','venue'=>'text','syc_score'=>'number','opponent_score'=>'number','status'=>'select:upcoming,played']],
'news'=>['title'=>'News','fields'=>['title'=>'text','body'=>'textarea','image'=>'url','published'=>'checkbox']],
'gallery'=>['title'=>'Gallery','fields'=>['image_url'=>'url','caption'=>'text']],
'sponsors'=>['title'=>'Sponsors','fields'=>['name'=>'text','tier'=>'text','logo'=>'url','website'=>'url']],
'messages'=>['title'=>'Messages','readonly'=>true],
'settings'=>['title'=>'Club settings','fields'=>['contact_email'=>'text','contact_phone'=>'text','facebook_url'=>'url','instagram_url'=>'url','youtube_url'=>'url']]
];
$section=$_GET['section']??'players'; if(!isset($schemas[$section]))$section='players'; $meta=$schemas[$section]; $notice='';
if($_SERVER['REQUEST_METHOD']==='POST' && empty($meta['readonly'])){
 $id=(int)($_POST['id']??0);$data=[];
 foreach($meta['fields'] as $field=>$type){$value=$type==='checkbox'?(isset($_POST[$field])?'true':'false'):trim($_POST[$field]??'');if($type==='datetime-local' && $value)$value=str_replace('T',' ',$value);$data[$field]=$value===''?null:$value;}
 if($section==='settings'){foreach($data as $k=>$v){$q=db()->prepare('INSERT INTO settings(key,value) VALUES(:k,:v) ON CONFLICT(key) DO UPDATE SET value=EXCLUDED.value');$q->execute(['k'=>$k,'v'=>$v??'']);}}
 elseif($id){$sets=[];foreach(array_keys($data) as $k)$sets[]="$k=:$k";$data['id']=$id;$q=db()->prepare("UPDATE $section SET ".implode(',',$sets)." WHERE id=:id");$q->execute($data);}
 else{$cols=array_keys($data);$q=db()->prepare("INSERT INTO $section(".implode(',',$cols).") VALUES(:".implode(',:',$cols).")");$q->execute($data);}
 flash('Saved successfully.');header('Location: manage.php?section='.$section);exit;
}
if(isset($_GET['delete']) && empty($meta['readonly'])){$q=db()->prepare("DELETE FROM $section WHERE id=:id");$q->execute(['id'=>(int)$_GET['delete']]);flash('Item deleted.');header('Location: manage.php?section='.$section);exit;}
$rows=[]; if($section==='settings'){foreach($meta['fields'] as $k=>$t)$rows[]=['id'=>0,'name'=>$k,'value'=>setting($k)];}elseif($section==='messages')$rows=db()->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();else $rows=db()->query("SELECT * FROM $section ORDER BY id DESC")->fetchAll();
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title><?=e($meta['title'])?> · SYC Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-page"><header class="admin-head"><a class="brand" href="../"><span class="crest">SYC</span><b>SANTI YUWA CLUB</b></a><a href="dashboard.php">← Dashboard</a></header><main class="admin-main"><span class="eyebrow">CONTENT MANAGEMENT</span><h1><?=e($meta['title'])?></h1><div class="admin-links"><?php foreach($schemas as $k=>$v): ?><a href="?section=<?=$k?>"><?=e($v['title'])?> →</a><?php endforeach; ?></div>
<?php if(empty($meta['readonly'])): ?><form class="form-card admin-form" method="post"><h2><?= $section==='settings'?'Update club details':'Add / update '.$meta['title']?></h2><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value=""><div class="form-grid"><?php foreach($meta['fields'] as $field=>$type): ?><label><?=e(ucwords(str_replace('_',' ',$field)))?><?php if($type==='textarea'): ?><textarea name="<?=$field?>" rows="4"></textarea><?php elseif($type==='checkbox'): ?><input type="checkbox" name="<?=$field?>" value="1"><?php elseif(str_starts_with($type,'select:')): ?><select name="<?=$field?>"><?php foreach(explode(',',substr($type,7)) as $opt): ?><option value="<?=$opt?>"><?=$opt?></option><?php endforeach; ?></select><?php else: ?><input type="<?=$type?>" name="<?=$field?>" <?=in_array($field,['name','opponent','title','image_url'])?'required':''?>><?php endif; ?></label><?php endforeach; ?></div><button class="btn">Save changes</button></form><?php endif; ?>
<div class="table-wrap"><table><thead><tr><th>Record</th><th>Details</th><?php if(empty($meta['readonly'])):?><th>Action</th><?php endif;?></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td>#<?=e((string)($r['id']??''))?> <?=e((string)($r['name']??$r['title']??$r['opponent']??$r['email']??''))?></td><td><?php foreach($r as $k=>$v)if($k!=='id')echo '<small><b>'.e($k).':</b> '.e((string)$v).' </small><br>';?></td><?php if(empty($meta['readonly'])):?><td><?php if($section!=='settings'):?><a href="?section=<?=$section?>&delete=<?=(int)$r['id']?>" onclick="return confirm('Delete this record?')">Delete</a><?php endif;?></td><?php endif;?></tr><?php endforeach; ?></tbody></table></div></main></body></html>
