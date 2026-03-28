@extends('layouts.garden')

@section('title', 'ありがとうのへや - つたえる')

@section('content')
<link rel="stylesheet" href="{{ asset('css/arigatou.css') }}">
<link rel="stylesheet" href="{{ asset('css/interview.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Kiwi+Maru:wght@300;400;500&display=swap" rel="stylesheet">

<div id="scene-arigatou-room" class="scene active arigatou-bg">
    <main class="garden-map" style="padding: 20px 0;">
        <div id="wrapper" class="arigatou-card" style="margin: 0 auto 40px auto; max-width: 90%; padding: 25px;">
            
            <!-- 録音セクション -->
            <section id="section_interview">
                <div class="arigatou-header">
                    <h2 style="font-size: 1.5rem;">💌 ありがとうを つたえよう</h2>
                    <p>{{ $interviewer->name }} さんから {{ $interviewee->name }} さんへ</p>
                </div>

                <div id="interview_script" style="background: rgba(255,255,255,0.5); padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px dashed var(--arigatou-pink-dark); margin-top: 20px;">
                    <p style="font-weight: bold; color: #880e4f; margin-bottom: 10px; font-size: 0.9rem;">
                        「{{ $interviewer->name }} から {{ $interviewee->name }}（パパ/ママ）へ、ありがとうを言います」と言って始めてね
                    </p>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li>「{{ $interviewee->name }}さん、ありがとう！」</li>
                        <li>「（理由や 気持ちを おはなししてね）」</li>
                        <li>「（さいごに）ありがとう！」</li>
                    </ul>
                </div>

                <div id="status_indicator" style="margin-bottom: 20px; font-weight: bold; color: var(--arigatou-pink-dark); text-align: center;">👉 録音ボタンを押してね</div>
                
                <div style="display: flex; gap: 10px; justify-content: center; margin-bottom: 20px;">
                    <button id="btn_record_start" class="btn-puni-small" style="background: #ef9a9a;">
                        <span id="recording_indicator" class="recording-dot" style="display: none;"></span>🔴 録音スタート
                    </button>
                    <button id="btn_record_stop" class="btn-puni-small" style="background: #b0bec5;" disabled>⬛ ストップ</button>
                </div>

                <div style="text-align: center;">
                    <button id="btn_send_voice" class="btn-puni" style="width: 100%; background: linear-gradient(135deg, #f06292 0%, #ec407a 100%); box-shadow: 0 6px 0 #c2185b; color: white;" disabled>
                        🌸 ありがとうを つたえる 🌸
                    </button>
                    <input type="hidden" id="room_type" value="arigatou">
                </div>
            </section>

            <!-- 処理中セクション -->
            <section id="section_processing" style="display:none; text-align: center; padding: 40px 0;">
                <div class="loader" style="margin: 0 auto 20px auto;"></div>
                <h2 style="color: var(--arigatou-pink-dark);">ただいま ありがとうスタンプを 作成中...</h2>
                <p>心温まるスタンプを デザインしています。<br>ちょっとだけ 待っててね！</p>
            </section>

            <!-- 結果セクション -->
            <section id="section_result" style="display:none; text-align: center;">
                <h2 class="arigatou-header">✨ ありがとうのスタンプ ✨</h2>
                
                <!-- スタンプアニメーションエリア -->
                <div id="arigatou_stamp_area">
                    <div class="stamp-container" id="stamp_container">
                        <div class="stamp-circle">
                            <div class="stamp-keyword" id="result_stamp_text" style="font-size: 1.2rem; padding: 0 15px; line-height: 1.4;"></div>
                        </div>
                    </div>
                </div>

                <!-- メッセージカード -->
                <div id="arigatou_message_card" class="arigatou-message-card" style="display: none;">
                    <p id="result_award_comment"></p>
                    <div style="text-align: right; margin-top: 15px; font-size: 0.9rem; color: #880e4f;">
                        <span id="award_date"></span>
                    </div>
                </div>

                <hr style="border: none; border-top: 2px dashed var(--arigatou-pink); margin: 30px 0 20px 0;">
                
                <div style="margin-bottom: 20px; background: white; border-radius: 12px; border: 2px solid var(--arigatou-pink); padding: 15px;">
                    <h4 style="margin-top: 0; color: #880e4f; font-size: 0.95rem; border-bottom: 1px dotted var(--arigatou-pink); padding-bottom: 5px; text-align: left;">【{{ $interviewer->name }} の こえ】</h4>
                    <audio id="result_audio_player" controls style="width:100%; margin-top: 10px;"></audio>
                </div>

                <div id="result_transcription" style="text-align: left; max-height: 200px; overflow-y: auto; background: white; padding: 15px; border-radius: 12px; border: 2px solid var(--arigatou-pink); font-size: 0.95rem; line-height: 1.6; color: #5c4033;">
                    <!-- 文字起こし結果 -->
                </div>

                <div style="display: flex; gap: 10px; justify-content: center; margin-top: 30px;">
                    <button id="btn_save_record" class="btn-puni-small" style="background: linear-gradient(135deg, #a5d6a7 0%, #81c784 100%);">
                        💾 ほぞんする
                    </button>
                    <button id="btn_delete_record" class="btn-puni-small" style="background: linear-gradient(135deg, #ef9a9a 0%, #e57373 100%);">
                        🗑️ けす
                    </button>
                </div>
            </section>
        </div>
    </main>
</div>

<!-- JS連携用データ -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<input type="hidden" id="interviewer_id" value="{{ $interviewer->id }}">
<input type="hidden" id="interviewer_name" value="{{ $interviewer->name }}">
<input type="hidden" id="interviewee_id" value="{{ $interviewee->id }}">
<input type="hidden" id="script_hint_value" value="{{ implode(' ', $questionsText) }}">
<input type="hidden" id="route_store" value="{{ route('interview.store') }}">
<input type="hidden" id="route_update_status" value="{{ route('interview.update_status', ['id' => '__ID__']) }}">
<input type="hidden" id="url_garden" value="{{ route('garden') }}">
<input type="hidden" id="kotonoha_id" value="">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- 独自の処理JS -->
<script src="{{ asset('js/interview.js') }}"></script>
@endsection

@push('scripts')
<script>
    // Arigatou専用のアニメーション関数
    window.playArigatouAnimation = function(stampText) {
        console.log("playArigatouAnimation called with:", stampText);
        $("#result_stamp_text").text(stampText);
        
        setTimeout(() => {
            $("#stamp_container").addClass("stamp-active");
            
            // スタンプが押された後にメッセージカードを表示
            setTimeout(() => {
                $("#arigatou_message_card").fadeIn(1000);
                if (typeof window.addSparkles === 'function') {
                    window.addSparkles();
                }
            }, 600);
        }, 300);
    };

    // 文字起こしの話者名が一致するように、interviewer_nameをセット
    window.interviewerName = "{{ $interviewer->name }}";
</script>
@endpush
