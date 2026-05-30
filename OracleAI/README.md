# OracleAI 智慧卜卦系統

## 技術
- PHP 8+
- MySQL / MariaDB
- XAMPP 可直接執行
- 可選 Groq AI API，沒有 API Key 也能用本機規則產生解讀

## 安裝方式
1. 將 `oracle_ai_system` 放到 `xampp/htdocs/`
2. 開啟 phpMyAdmin
3. 匯入 `sql/oracle_ai.sql`
4. 瀏覽器開啟：`http://localhost/oracle_ai_system/`

## 預設帳號
管理員：
- Email: `admin@example.com`
- Password: `admin1234`

一般使用者：
- Email: `user@example.com`
- Password: `admin1234`

## AI API 設定
預設不需要 API Key。
若要使用 Groq，可在系統環境變數設定：

```bash
AI_API_KEY=你的_API_KEY
AI_MODEL=llama-3.1-8b-instant
```

正式部署時，不要把 API Key 寫死在程式碼內。

## 功能
- 使用者註冊 / 登入
- 易經卦象、籤詩、塔羅單牌
- AI / 本機規則白話解讀
- 歷史紀錄
- 後台儀表板
- 易經卦象 CRUD
- 全部卜卦紀錄查詢

## 專題包裝名稱
基於生成式 AI 之易經卦象智慧解讀與人生決策輔助系統
