function updateDateTime() {
    const now = new Date();

    // 曜日
    const week = ['日', '月', '火', '水', '木', '金', '土'];

    // 日付
    const year  = now.getFullYear();
    const month = now.getMonth() + 1;
    const day   = now.getDate();
    const wday  = week[now.getDay()];

    // 時刻（0埋め）
    const hours   = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');

    // 表示
    document.getElementById('current-date').textContent =
        `${year}年${month}月${day}日(${wday})`;

    document.getElementById('current-time').textContent =
        `${hours}:${minutes}`;
}

// 初回表示
updateDateTime();

// 1秒ごとに更新
setInterval(updateDateTime, 1000);