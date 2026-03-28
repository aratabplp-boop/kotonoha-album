$(function(){
    // Laravel用CSRFトークンの設定
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let mediaRecorder; 
    let audioChunks = []; 
    let audioBlob = null; 
    let recordedMimeType = "audio/webm"; // デフォルト

    console.log("interview.js が読み込まれました。");

    // --- 録音開始 ---
    $("#btn_record_start").on("click", async function () {
        console.log("録音ボタンが押されました。");
        audioChunks = []; 

        try {
            const stream = await navigator.mediaDevices.getUserMedia({audio:true});
            
            // サポートされている形式を選択 (iPhone対応)
            if (MediaRecorder.isTypeSupported('audio/webm')) {
                recordedMimeType = 'audio/webm';
            } else if (MediaRecorder.isTypeSupported('audio/mp4')) {
                recordedMimeType = 'audio/mp4';
            } else if (MediaRecorder.isTypeSupported('video/mp4')) {
                recordedMimeType = 'video/mp4';
            }
            console.log("使用するMIMEタイプ:", recordedMimeType);

            mediaRecorder = new MediaRecorder(stream, { mimeType: recordedMimeType });

            mediaRecorder.ondataavailable = (e) => { 
                audioChunks.push(e.data);
            };

            mediaRecorder.start();
            
            $(this).prop("disabled", true); 
            $("#btn_record_stop").prop("disabled", false);
            $("#btn_send_voice").prop("disabled", true);
            $("#recording_indicator").show(); // ドット表示
            
            if ($("#room_type").val() === 'daijoubu') {
                $("#status_indicator").text('🧸 クマさんが応援しているよ！').css('color', '#1976d2');
                $("#bear_応援").fadeIn();
            } else {
                $("#status_indicator").text('🔴 録音中... 親子で楽しくお話ししてね！').css('color', 'red');
            }
        } catch(err) {
            alert('マイクのアクセスが許可されていません。');
            console.error(err);
        }
    });

    // --- 録音停止 ---
    $("#btn_record_stop").on("click", function(){
        console.log("停止ボタンが押されました");
        mediaRecorder.stop();

        mediaRecorder.onstop = () => {
            audioBlob = new Blob(audioChunks, {type: recordedMimeType});
            console.log("録音データが確定しました(" + recordedMimeType + ")。送信可能です。");

            $("#btn_record_start").prop("disabled", false).html('<span id="recording_indicator" class="recording-dot" style="display: none;"></span>🔴 録音しなおす');
            $("#btn_record_stop").prop("disabled", true);
            $("#btn_send_voice").prop("disabled", false); 
            $("#recording_indicator").hide(); // ドット隠す
            
            if ($("#room_type").val() === 'daijoubu') {
                $("#status_indicator").text('✅ 録音完了！だいじょうぶボタンを押してね').css('color', '#1976d2');
                $("#bear_応援").fadeOut();
            } else if ($("#room_type").val() === 'arigatou') {
                $("#status_indicator").text('✅ 録音完了！「つたえる」ボタンを押してね').css('color', '#e91e63');
            } else {
                $("#status_indicator").text('✅ 録音完了！「表彰タイムへ」ボタンを押してね').css('color', 'green');
            }
        };
    });

    // --- 送信実行 ---
    $("#btn_send_voice").on("click", function(event){
        event.preventDefault(); // デフォルトの送信挙動（GET等）を完全に防ぐ
        
        if(!audioBlob) return;
        console.log("送信を開始します。");

        $("#section_interview").hide();
        $("#section_processing").show();

        const formData = new FormData();
        formData.append("voice_data", audioBlob);
        formData.append("script_hint", $("#script_hint_value").val());
        formData.append("interviewer_id", $("#interviewer_id").val()); 
        formData.append("interviewee_id", $("#interviewee_id").val());
        formData.append("room_type", $("#room_type").val() || 'interview');

        const routeStore = $("#route_store").val();

        $.ajax({
            url: routeStore,
            method: "POST", // 確実にPOSTで送る
            data: formData,      
            processData: false,  
            contentType: false,
            timeout: 65000,      // さくらサーバ対策（65秒タイムアウト）
            success: function(response){
                console.log("解析成功", response);
                
                // 結果のセット
                $("#kotonoha_id").val(response.id);
                $("#result_award_name").text(response.award_name);
                // だいじょうぶルームの場合は、全パートを統合して表示
                if ($("#room_type").val() === 'daijoubu' && typeof response.award_comment === 'object') {
                    const c = response.award_comment;
                    $("#result_award_comment").html(`<div style="line-height: 1.8;">${c.part1}<br>${c.part2}<br>${c.part3}</div>`);
                } else {
                    $("#result_award_comment").text(response.award_comment);
                }
                
                let dateStr = new Date().toLocaleDateString('ja-JP', {year: 'numeric', month: 'long', day: 'numeric'});
                $("#award_date").text(dateStr);

                // 音声プレビュー（シンボリックリンクが正しければこれで再生できる）
                if(response.audio_url) {
                    $("#result_audio_player").attr("src", response.audio_url);
                } else {
                    // Blobから直接プレビューさせるフォールバック
                    $("#result_audio_player").attr("src", URL.createObjectURL(audioBlob));
                }

                // 文字起こしの組み立て（話者別に色アミをかける）
                let transcriptHtml = '';
                if(response.transcription && Array.isArray(response.transcription)) {
                    let interviewerName = $("#interviewer_name").val() || "親";
                    response.transcription.forEach(t => {
                        // speaker または name、および text または content の両方に対応
                        let sName = t.speaker || t.name || t.role || "？";
                        let sText = t.text || t.content || "(文字起こしなし)";
                        
                        let isInterviewer = (sName === interviewerName || sName.includes('親') || sName.includes('インタビュアー'));
                        let bgColor = isInterviewer ? '#e3f2fd' : '#fff9c4'; 
                        
                        transcriptHtml += `<div style="margin-bottom: 8px;">
                            <span style="background-color: ${bgColor}; padding: 3px 8px; border-radius: 4px; display: inline-block;">
                                <strong>${sName}</strong>: ${sText}
                            </span>
                        </div>`;
                    });
                }
                $("#result_transcription").html(transcriptHtml);
                // console.log("Transcript built:", transcriptHtml);

                $("#section_processing").hide();
                $("#section_result").show();

                // だいじょうぶルームの特別演出
                if ($("#room_type").val() === 'daijoubu') {
                    playDaijoubuAnimation(response.award_comment);
                }
                
                // ありがとうのへやの特別演出
                if ($("#room_type").val() === 'arigatou' && typeof window.playArigatouAnimation === 'function') {
                    window.playArigatouAnimation(response.stamp_text);
                }
            },
            error: function(err) {
                console.error("エラー", err);
                $("#section_processing").hide();
                $("#section_interview").show();

                // 部屋タイプに合わせてボタン名を決める
                let roomType = $("#room_type").val();
                let btnName = "「表彰タイムへ（送信）」"; 
                if (roomType === 'daijoubu') btnName = "「だいじょうぶマジック！」";
                else if (roomType === 'arigatou') btnName = "「ありがとうを つたえる」";

                alert(`おはなしが うまく とどかなかったみたい 💦\nごめんね、もういちど 下の ${btnName} ボタンを おして、もう1回おくってみてね！`);
            }
        });
    });

    // --- 保存処理 ---
    $("#btn_save_record").on("click", function(){
        const id = $("#kotonoha_id").val();
        if(!id) return;

        const baseUrl = $("#route_update_status").val();
        const updateUrl = baseUrl.replace('__ID__', id);

        $(this).prop("disabled", true).text("保存中...");
        $("#btn_delete_record").prop("disabled", true);

        $.ajax({
            url: updateUrl,
            type: "POST",
            data: { action: 'save' },
            success: function(res){
                alert("新しいコトノハを記録しました！");
                const gardenUrl = $("#url_garden").val() || '/garden';
                // console.log("Redirecting to garden:", gardenUrl);
                window.location.href = gardenUrl;
            },
            error: function(){
                alert("エラーが発生しました");
                $("#btn_save_record").prop("disabled", false).text("💾 この内容で保存する");
                $("#btn_delete_record").prop("disabled", false);
            }
        });
    });

    // --- 削除処理 ---
    $("#btn_delete_record").on("click", function(){
        const id = $("#kotonoha_id").val();
        if(!id) return;

        const baseUrl = $("#route_update_status").val();
        const updateUrl = baseUrl.replace('__ID__', id);

        if(!confirm("せっかくの記録ですが、本当に削除しますか？")) return;

        $(this).prop("disabled", true).text("削除中...");
        $("#btn_save_record").prop("disabled", true);

        $.ajax({
            url: updateUrl,
            type: "POST",
            data: { action: 'delete' },
            success: function(res){
                alert("記録を削除しました。");
                const gardenUrl = $("#url_garden").val() || '/garden';
                // console.log("Redirecting to garden after delete:", gardenUrl);
                window.location.href = gardenUrl;
            },
            error: function(){
                alert("エラーが発生しました");
                $("#btn_delete_record").prop("disabled", false).text("🗑️ 削除する");
                $("#btn_save_record").prop("disabled", false);
            }
        });
    });
});

/**
 * だいじょうぶルームの歌詞アニメーション演出
 */
function playDaijoubuAnimation(commentStr) {
    let comment;
    try {
        // 文字列として来ている場合はパース
        comment = typeof commentStr === 'string' ? JSON.parse(commentStr) : commentStr;
    } catch(e) {
        console.error("JSON parse error for award_comment", e);
        return;
    }

    if (!comment.part1) return;

    const $area = $("#daijoubu_animation_area");
    const $display = $("#lyric_display");
    
    $area.css('display', 'flex').show();
    $(".award-style-card").hide(); // アニメーション中は賞状を隠す

    // シーケンス（よりゆっくりと展開）
    showNextPart(comment.part1, 0)
        .then(() => showNextPart(comment.part2, 4000))
        .then(() => showNextPart(comment.part3, 4000))
        .then(() => {
            setTimeout(() => {
                $area.fadeOut(1000, () => {
                    $(".award-style-card").fadeIn(1200);
                    addSparkles();
                });
            }, 3000);
        });

    function showNextPart(text, delay) {
        return new Promise(resolve => {
            setTimeout(() => {
                $display.fadeOut(300, function() {
                    $(this).text(text).fadeIn(500);
                });
                resolve();
            }, delay);
        });
    }
}

/**
 * キラキラ演出（簡易版）
 */
/**
 * キラキラ演出（簡易版）
 */
window.addSparkles = function() {
    for (let i = 0; i < 20; i++) {
        let $sparkle = $('<div class="sparkle">✨</div>').css({
            position: 'absolute',
            left: Math.random() * 100 + '%',
            top: Math.random() * 100 + '%',
            fontSize: (Math.random() * 20 + 20) + 'px',
            opacity: 0,
            zIndex: 9999
        });
        $("#section_result").append($sparkle);
        $sparkle.animate({ opacity: 1, top: '-=50px' }, 1000, function() {
            $(this).fadeOut(500, function() { $(this).remove(); });
        });
    }
}
