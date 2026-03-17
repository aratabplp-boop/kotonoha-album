$(function () {
    const currentPath = window.location.pathname;
    const isInsideRoom = currentPath.indexOf('/rooms/') !== -1;
    const msg = "きょうも たくさん おはなし ききたいな！";

    // #btn-start および #btn-to-home の処理は各Bladeファイルに移植済みのため削除

    // --- ③ お庭の「各おへや」をクリックした時の処理 ---
    $('.room').on('click', function () {
        const roomUrl = $(this).data('url');
        const roomName = $(this).data('room');

        if (roomUrl) {
            window.location.href = roomUrl;
            return;
        }

        if (!roomName) return; 
        console.log(roomName + " のお部屋に移動します");
        // 例: interview なら rooms/interview.php へ
        window.location.href = 'rooms/' + roomName + '.php';
    });

    // --- フッターナビゲーション ---
    $('.nav-btn').on('click', function (e) {
        const targetPage = $(this).attr('href');
        if (!targetPage || targetPage === '#' || targetPage === '') return;
        e.preventDefault();

        let finalDestination = targetPage;


        // 目的地（album, unei等）はすべてお庭（ルート）
        // だから、今「お部屋（rooms）」にいる時だけ、一歩外（../）に出る。
        // お庭にいるなら、そのままそのファイルを開く。
        if (isInsideRoom) {
            finalDestination = '../' + targetPage;
        }

        console.log("移動先: " + finalDestination);
        window.location.href = finalDestination;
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