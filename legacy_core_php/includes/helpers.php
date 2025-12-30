<?php
function e($s){ return htmlspecialchars($s, ENT_QUOTES); }
function ensure_dir($p){ if(!is_dir($p)) return mkdir($p,0755,true); return true; }
?>