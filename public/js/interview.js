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

    console.log("interview.js が読み込まれました。");

    // --- 録音開始 ---
    $("#btn_record_start").on("click", async function () {
        console.log("録音ボタンが押されました。");
        audioChunks = []; 

        try {
            const stream = await navigator.mediaDevices.getUserMedia({audio:true});
            mediaRecorder = new MediaRecorder(stream);

            mediaRecorder.ondataavailable = (e) => { 
                audioChunks.push(e.data);
            };

            mediaRecorder.start();
            
            $(this).prop("disabled", true); 
            $("#btn_record_stop").prop("disabled", false);
            $("#btn_send_voice").prop("disabled", true);
            $("#status_indicator").text('🔴 録音中... 親子で楽しくお話ししてね！').css('color', 'red');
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
            audioBlob = new Blob(audioChunks, {type: "audio/webm"});
            console.log("録音データが確定しました。送信可能です。");

            $("#btn_record_start").prop("disabled", false).text("🔴 録音しなおす");
            $("#btn_record_stop").prop("disabled", true);
            $("#btn_send_voice").prop("disabled", false); 
            $("#status_indicator").text('✅ 録音完了！表彰ボタンを押してね').css('color', 'green');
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
                $("#result_award_comment").text(response.award_comment);
                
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
                        let isInterviewer = (t.speaker === interviewerName || t.speaker.includes('親') || t.speaker.includes('インタビュアー'));
                        let bgColor = isInterviewer ? '#e3f2fd' : '#fff9c4'; // インタビュアー：水色 / 回答者：黄色
                        
                        transcriptHtml += `<div style="margin-bottom: 8px;">
                            <span style="background-color: ${bgColor}; padding: 3px 8px; border-radius: 4px; display: inline-block;">
                                <strong>${t.speaker}</strong>: ${t.text}
                            </span>
                        </div>`;
                    });
                }
                $("#result_transcription").html(transcriptHtml);

                $("#section_processing").hide();
                $("#section_result").show();
            },
            error: function(err) {
                console.error("エラー", err);
                $("#section_processing").hide();
                $("#section_interview").show();
                alert("ごめんね、いまGeminiがおつかれみたい。もう一度「送信」を押してみて！");
            }
        });
    });

    // --- 保存処理 ---
    $("#btn_save_record").on("click", function(){
        const id = $("#kotonoha_id").val();
        if(!id) return;

        $(this).prop("disabled", true).text("保存中...");
        $("#btn_delete_record").prop("disabled", true);

        $.ajax({
            url: `/interview/update-status/${id}`,
            type: "POST",
            data: { action: 'save' },
            success: function(res){
                alert("新しいコトノハを記録しました！");
                window.location.href = '/garden'; // ガーデンへ戻る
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

        if(!confirm("せっかくの記録ですが、本当に削除しますか？")) return;

        $(this).prop("disabled", true).text("削除中...");
        $("#btn_save_record").prop("disabled", true);

        $.ajax({
            url: `/interview/update-status/${id}`,
            type: "POST",
            data: { action: 'delete' },
            success: function(res){
                alert("記録を削除しました。");
                window.location.href = '/garden'; // ガーデンへ戻る
            },
            error: function(){
                alert("エラーが発生しました");
                $("#btn_delete_record").prop("disabled", false).text("🗑️ 削除する");
                $("#btn_save_record").prop("disabled", false);
            }
        });
    });
});
