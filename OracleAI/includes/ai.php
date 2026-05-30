<?php
function local_interpretation($question, $category, $method, $result){
    $name = $result['name'] ?? ($result['card_name'] ?? '未知結果');
    $meaning = $result['meaning'] ?? ($result['explanation'] ?? ($result['upright_meaning'] ?? '')); 
    return "【白話解讀】\n你抽到的是「{$name}」。這代表目前狀態不是單純的好或壞，而是提醒你先看清楚局勢、調整節奏，再做決定。\n\n【目前情勢】\n問題分類：{$category}\n你的問題：{$question}\n原始意涵：{$meaning}\n\n【行動建議】\n1. 先把問題拆成可控制與不可控制兩部分。\n2. 近期不要只靠情緒決定，建議整理資訊、詢問可信任的人。\n3. 若是感情或人際，先降低對抗；若是工作或學業，先補強準備度。\n\n【風險提醒】\n避免把卜卦結果當成唯一答案。它比較適合作為反思工具，而不是替你決定人生。\n\n【一句話】\n先穩住自己，你會比現在更清楚下一步。";
}

function ai_interpretation($question, $category, $method, $result){
    if(!AI_API_KEY) return local_interpretation($question,$category,$method,$result);
    $name = $result['name'] ?? ($result['card_name'] ?? '未知結果');
    $meaning = $result['meaning'] ?? ($result['explanation'] ?? ($result['upright_meaning'] ?? ''));
    $prompt = "你是一位理性、溫和、具有心理諮詢風格的卜卦解讀助手。不可宣稱能預測未來。\n使用者問題：{$question}\n分類：{$category}\n卜卦方式：{$method}\n抽到結果：{$name}\n原始解釋：{$meaning}\n請用繁體中文輸出：1白話解讀 2目前情勢 3行動建議 4風險提醒 5一句鼓勵語。";
    $payload = ['model'=>AI_MODEL,'messages'=>[['role'=>'user','content'=>$prompt]],'temperature'=>0.7];
    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.AI_API_KEY],CURLOPT_POSTFIELDS=>json_encode($payload)]);
    $res = curl_exec($ch); curl_close($ch);
    $data = json_decode($res,true);
    return $data['choices'][0]['message']['content'] ?? local_interpretation($question,$category,$method,$result);
}
?>
