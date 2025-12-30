<?php
require_once __DIR__.'/../includes/db.php';
$comics = $conn->query('SELECT * FROM comics ORDER BY created_at DESC LIMIT 12')->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'>
<title>HyperScans</title><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'></head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light"><div class="container"><a class="navbar-brand" href="/">HyperScans</a>
<div><a class="btn btn-sm btn-outline-primary" href="/public/register.php">Sign up</a> <a class="btn btn-sm btn-primary" href="/public/login.php">Log in</a></div></div></nav>
<div class="container py-4">
  <h2>Recent Comics</h2>
  <div class="row">
  <?php foreach($comics as $c): ?>
    <div class="col-md-3 mb-3"><div class="card"><img src="<?=e($c['cover_path']?:'/assets/images/placeholder.png')?>" class="card-img-top" style="height:180px;object-fit:cover"><div class="card-body"><h5><?=e($c['title'])?></h5><p><?=e(substr($c['description'],0,80))?>...</p><a href="/public/comics.php?id=<?=e($c['id'])?>" class="btn btn-sm btn-primary">Open</a></div></div></div>
  <?php endforeach; ?>
  </div>
</div>
</body></html>
