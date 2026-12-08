<?php require 'inc.php'; header('Content-Type: application/json'); if(!user()){echo '[]';exit;}
$st=db()->prepare("SELECT id,pesan FROM sc_notif WHERE user_id=? AND dibaca=0"); $st->execute([user()['id']]); $n=$st->fetchAll();
if($n){ db()->prepare("UPDATE sc_notif SET dibaca=1 WHERE user_id=?")->execute([user()['id']]); }
echo json_encode(array_column($n,'pesan'));
