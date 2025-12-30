<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/helpers.php'; session_start(); if(!isset($_SESSION['admin'])) header('Location: login.php');
if($_SERVER['REQUEST_METHOD']=='POST'){
  $title = $_POST['title']; $desc = $_POST['description']; $author = $_POST['author']; $genre = $_POST['genre'];
  $coverPath = null;
  if(isset($_FILES['cover']) && $_FILES['cover']['error']==0){
    $coverDir = __DIR__.'/../public/uploads/covers/'; ensure_dir($coverDir);
    $name = time().'_'.basename($_FILES['cover']['name']); $dest = $coverDir.$name;
    if(move_uploaded_file($_FILES['cover']['tmp_name'],$dest)) $coverPath = '/uploads/covers/'.$name;
  }
  $stmt = $conn->prepare('INSERT INTO comics (title,description,author,genre,cover_path) VALUES (?,?,?,?,?)'); $stmt->bind_param('sssss',$title,$desc,$author,$genre,$coverPath); if($stmt->execute()){ $comic_id = $stmt->insert_id;
    if(isset($_FILES['pages_zip']) && $_FILES['pages_zip']['error']==0){
      $tmp = __DIR__.'/../tmp/'; ensure_dir($tmp); $zipPath = $tmp.time().'_'.basename($_FILES['pages_zip']['name']); move_uploaded_file($_FILES['pages_zip']['tmp_name'],$zipPath);
      $zip = new ZipArchive; if($zip->open($zipPath)===TRUE){ $extractDir = __DIR__.'/../public/uploads/pages/comic_'.$comic_id.'/'; ensure_dir($extractDir); $zip->extractTo($extractDir); $zip->close();
        $files = array_values(array_diff(scandir($extractDir), array('.','..')));
        // create chapter 1
        $conn->query("INSERT INTO chapters (comic_id,chapter_number,title) VALUES ($comic_id,1,'Chapter 1')"); $chapter_id = $conn->insert_id;
        $pno = 1; foreach($files as $f){ $path = '/uploads/pages/comic_'.$comic_id.'/'.$f; $conn->query("INSERT INTO pages (chapter_id,page_number,image_path) VALUES ($chapter_id,$pno,'".$conn->real_escape_string($path)."')"); $pno++; }
      } unlink($zipPath);
    }
    header('Location: dashboard.php?ok=1'); exit;
  } else { die('db error'); }
}
?>
<!doctype html><html><body><h3>Upload Comic (Full)</h3><form method='post' enctype='multipart/form-data'><input name='title' placeholder='Title'><br><input name='author' placeholder='Author'><br><input name='genre' placeholder='Genre'><br><textarea name='description'></textarea><br>Cover: <input type='file' name='cover'><br>Pages (zip): <input type='file' name='pages_zip'><br><button>Upload</button></form></body></html>
