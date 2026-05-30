document.querySelectorAll('.confirm-delete').forEach(btn=>btn.addEventListener('click',e=>{if(!confirm('確定要刪除這筆資料嗎？'))e.preventDefault();}));
