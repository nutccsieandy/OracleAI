<?php require_once __DIR__.'/includes/layout.php'; render_header('首頁'); ?>
<main class="container hero">
  <section>
    <span class="badge">AI × 易經 × 反思</span>
    <h1>OracleAI 智慧卜卦系統</h1>
    <p class="muted">結合易經卦象、籤詩、塔羅與 AI 白話解讀，將傳統命理轉化為「情境分析、心理反思、行動建議」的資訊系統專案。</p>
    <p><a class="btn" href="divination.php">開始卜卦</a> <a class="btn secondary" href="register.php">建立帳號</a></p>
  </section>
  <section class="card"><div class="oracle-symbol">☯</div><h3></h3><p class="muted">
數據推演乾坤，AI 解讀天機 —— OracleAI，你的人生命理導航儀。</p></section>
</main>
<section class="container grid">
 <div class="stat"><h3>易經六十四卦</h3><p class="muted">以卦象知識庫搭配 AI 生成白話建議。</p></div>
 <div class="stat"><h3>籤詩抽籤</h3><p class="muted">適合做今日提醒、感情、人際與學業方向。</p></div>
 <div class="stat"><h3>塔羅三牌</h3><p class="muted">可擴充過去、現在、未來三階段分析。</p></div>
</section>
<?php render_footer(); ?>
