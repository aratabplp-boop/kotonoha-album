$(function () {
    const currentPath = window.location.pathname;
    const isInsideRoom = currentPath.indexOf('/rooms/') !== -1;
    const msg = "きょうも たくさん おはなし ききたいな！";

    // #btn-start および #btn-to-home の処理は各Bladeファイルに移植済みのため削除

    // --- ③ お庭の「各おへや」をクリックした時の処理 ---
    $('.room').on('click', function () {
        const roomUrl = $(this).data('url');
        if (roomUrl) {
            window.location.href = roomUrl;
        }
    });

    // --- フッターナビゲーション ---
    $('.nav-btn').on('click', function (e) {
        const targetPage = $(this).attr('href');
        if (!targetPage || targetPage === '#' || targetPage === '') return;
        
        // すべて route() で絶対パス（またはベースURLからのパス）が渡されるため、
        // そのまま遷移させる。
        window.location.href = targetPage;
    });

    // --- ⑤ 現在地の光（active）の判定 ---
    const currentFile = currentPath.split("/").pop();
    $('.nav-btn').each(function () {
        const btnHref = $(this).attr('href');
        const isHome = (currentFile === "" || currentFile === "index.php" || currentFile === "home.php") && btnHref === "home.php";

        if (btnHref === currentFile || isHome) {
            $(this).addClass('active');
        }
    });

});