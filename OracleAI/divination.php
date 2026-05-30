<?php require_once __DIR__.'/includes/layout.php'; require_once __DIR__.'/includes/ai.php'; $u=require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $question=trim($_POST['question']??''); $category=$_POST['category']??'其他'; $method=$_POST['method']??'iching';
 if(!$question){ flash('error','請輸入問題。'); header('Location: divination.php'); exit; }
 if($method==='iching'){ $rows=$pdo->query('SELECT * FROM iching_hexagrams')->fetchAll(); $result=$rows[array_rand($rows)]; $result_id=$result['id']; $result_name=$result['name']; }
 elseif($method==='stick'){ $rows=$pdo->query('SELECT * FROM fortune_sticks')->fetchAll(); $result=$rows[array_rand($rows)]; $result_id=$result['id']; $result_name='第'.$result['stick_number'].'籤 '.$result['level']; }
 else{ $rows=$pdo->query('SELECT * FROM tarot_cards')->fetchAll(); $result=$rows[array_rand($rows)]; $result_id=$result['id']; $result_name=$result['card_name']; }
 $ai=ai_interpretation($question,$category,$method,$result);
 $stmt=$pdo->prepare('INSERT INTO divination_records(user_id,question,category,method,result_id,result_name,ai_response) VALUES(?,?,?,?,?,?,?)');
 $stmt->execute([$u['id'],$question,$category,$method,$result_id,$result_name,$ai]);
 header('Location: result.php?id='.$pdo->lastInsertId()); exit;
}
render_header('開始卜卦'); ?>
<main class="container"><form class="form-card" method="post"><h2>開始卜卦</h2><p class="muted">請用一個具體問題開始，例如：「我最近適合準備研究所推甄嗎？」</p><label>你的問題</label><textarea name="question" placeholder="請輸入你想詢問的問題"></textarea><div class="grid2"><div><label>問題分類</label><select name="category"><option>感情</option><option>學業</option><option>工作</option><option>財運</option><option>人際</option><option>健康</option><option>其他</option></select></div><div><label>卜卦模式</label><select name="method"><option value="iching">易經卦象</option><option value="stick">籤詩抽籤</option><option value="tarot">塔羅單牌</option></select></div></div><p><button>產生 AI 解讀</button></p></form></main><?php render_footer(); ?>
