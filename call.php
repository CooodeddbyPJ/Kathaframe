<?php require 'config.php'; $db=db(); $d=$_GET['date']??date('Y-m-d'); $h=fn($v)=>htmlspecialchars((string)$v);
$q=$db->prepare('SELECT s.*,l.name loc FROM scenes s LEFT JOIN locations l ON l.id=s.location_id WHERE sched_date=? ORDER BY s.id'); $q->execute([$d]);
$sh=$db->prepare('SELECT * FROM shots WHERE scene_id=?'); ?>
<!doctype html><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel=stylesheet>
<div class="container py-4"><h3>KathaFrame Call Sheet — <?=$h($d)?></h3><p class=text-muted>Read-only link. Change date: ?date=YYYY-MM-DD</p>
<?php foreach($q as $s): $sh->execute([$s['id']]); ?>
<div class="card mb-3"><div class=card-header><b><?=$h($s['title'])?></b> · <?=$h($s['loc'])?> · <?=$h($s['status'])?></div>
<ul class=list-group-flush><?php foreach($sh as $x): ?><li class=list-group-item><?=$h("$x[shot_type] / $x[angle] / $x[movement] · $x[lens] $x[aperture] · $x[lighting] · {$x['duration']}s")?></li><?php endforeach ?></ul></div>
<?php endforeach ?>
<h5>Talent &amp; Crew</h5><table class="table table-sm"><tr><th>Name</th><th>Role</th><th>Type</th><th>Ready</th></tr>
<?php foreach($db->query('SELECT * FROM crew ORDER BY kind,name') as $c): ?><tr><td><?=$h($c['name'])?></td><td><?=$h($c['role'])?></td><td><?=$h($c['kind'])?></td><td><?=$c['ready']?'✔':'—'?></td></tr><?php endforeach ?></table>
<h5>Equipment Checklist</h5><ul><?php foreach($db->query('SELECT * FROM equipment ORDER BY category') as $e): ?><li>☐ <?=$h("$e[name] ($e[category])")?></li><?php endforeach ?></ul></div>
