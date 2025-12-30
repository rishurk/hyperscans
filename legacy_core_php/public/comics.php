<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/helpers.php';
$comic_id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM comics WHERE id=?'); $stmt->bind_param('i',$comic_id); $stmt->execute(); $comic = $stmt->get_result()->fetch_assoc();
$chapters = $conn->query('SELECT * FROM chapters WHERE comic_id='.$comic_id.' ORDER BY chapter_number ASC')->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><body><div class="container"><div class="row"><div class="col-md-4"><img src='<?=e($comic['cover_path'])?>' class='img-fluid'></div><div class='col-md-8'><h2><?=e($comic['title'])?></h2><p><?=nl2br(e($comic['description']))?></p><h5>Chapters</h5><ul><?php foreach($chapters as $ch): ?><li><a href='/public/read.php?chapter_id=<?=e($ch['id'])?>'>Chapter <?=e($ch['chapter_number'])?> <?=e($ch['title'])?></a></li><?php endforeach; ?></ul></div></div></div></body></html>
