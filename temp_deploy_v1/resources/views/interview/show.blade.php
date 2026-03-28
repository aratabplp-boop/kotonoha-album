@extends('layouts.garden')

@section('title', $room_type === 'daijoubu' ? 'だいじょうぶのへや' : 'わくわくインタビューの部屋')

@section('content')
<link rel="stylesheet" href="{{ asset('css/interview.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Kiwi+Maru:wght@300;400;500&display=swap" rel="stylesheet">

<div id="scene-interview-room" class="scene active">
    <!-- main の overflow-y: auto / flex: 1 は style.css の .garden-map で定義されているためスクロールが内包されます -->
    <main class="garden-map" style="padding: 20px 0;">
        <div id="wrapper" class="card" style="margin: 0 auto 40px auto; max-width: 90%; padding: 20px;">
            <section id="section_interview">
                @if($room_type === 'daijoubu')
                    <div id="daijoubu_guide" style="background: #e3f2fd; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 2px solid #90caf9; font-size: 0.9rem; color: #1565c0;">
                        <strong>🧸 親御さんへ（励ましナビ）：</strong><br>
                        失敗をお話ししてくれたら、「話してくれてありがとう」と伝えてください。
                        最後は「〇〇だからだいじょうぶ！」で締めくくってくださいね。
                        クマさんも一緒に応援しているよ！
                    </div>
                    <div id="bear_応援" style="text-align: center; margin-bottom: 15px; display: none;">
                         <img src="{{ asset('img/mistake.png') }}" style="width: 80px; animation: bounce 1s infinite;" alt="応援クマさん">
                         <p style="font-weight: bold; color: #1976d2;">だいじょうぶ！きいてるよ！</p>
                    </div>
                    <h2 style="color: #1976d2;">🧸 だいじょうぶだよ！とお話ししよう</h2>
                @else
                    <h2>🎤 インタビューを始めよう！</h2>
                @endif
                    
                <div id="interview_script">
                    <p><strong>{{ $interviewer->name }}さんへ：</strong>「それではインタビューを始めます」と言ってから開始してくださいね！</p>
                    <ul>
                        <li>「お名前は何ですか？」</li>
                        @foreach ($questionsText as $q)
                            @if(trim($q))
                                <li>「{{ $q }}」</li>
                            @endif
                        @endforeach
                    </ul>
                </div>

                <div id="status_indicator" style="margin-bottom: 20px; font-weight: bold; color: var(--accent-color);">👉 録音ボタンを押してね</div>
                
                <div style="display: flex; gap: 10px; justify-content: center; margin-bottom: 20px;">
                    <button id="btn_record_start" class="btn-puni-small" style="background: #ef9a9a;">
                        <span id="recording_indicator" class="recording-dot" style="display: none;"></span>🔴 録音スタート
                    </button>
                    <button id="btn_record_stop" class="btn-puni-small" style="background: #b0bec5;" disabled>⬛ ストップ</button>
                </div>
                <hr style="border: none; border-top: 1px dashed #f0e6d6; margin: 20px 0;">
                <div style="text-align: center;">
                    <button id="btn_send_voice" class="btn-puni" style="width: 100%; {{ $room_type === 'daijoubu' ? 'background: linear-gradient(135deg, #81d4fa 0%, #29b6f6 100%); box-shadow: 0 6px 0 #0288d1;' : '' }}" disabled>
                        @if($room_type === 'daijoubu')
                            ✨ だいじょうぶマジック！ ✨
                        @else
                            ✨ 表彰タイムへ（送信） ✨
                        @endif
                    </button>
                    <input type="hidden" id="room_type" value="{{ $room_type }}">
                </div>
            </section>

            <!-- 処理中画面 -->
            <section id="section_processing" style="display:none;">
                <div class="loader"></div> 
                @if($room_type === 'daijoubu')
                    <h2>いま、クマさんがインタビューを聞いてるよ。</h2>
                    <p>だいじょうぶの表彰状を作ってるから、そのまま待っててね。</p>
                @else
                    <h2>表彰状を作っているよ...</h2>
                    <p>インタビューおつかれさまでした。<br>素敵な賞を考えているから、そのまま待っていてね！</p>
                @endif
            </section>

            <!-- 結果画面（AJAX通信後に表示） -->
            <section id="section_result" style="display:none; max-width: 100%; margin: 0 auto;">
                
                @if($room_type === 'daijoubu')
                    <!-- だいじょうぶアニメーション用エリア -->
                    <div id="daijoubu_animation_area" style="display: none; height: 350px; flex-direction: column; justify-content: center; align-items: center; text-align: center; position: relative;">
                        <div id="anim_bear_container" style="margin-bottom: 20px;">
                            <img src="{{ asset('img/mistake.png') }}" style="width: 120px;" alt="おしゃべりクマさん">
                        </div>
                        <div id="lyric_display" class="lyric-text" style="font-size: 1.4rem; font-weight: bold; color: #1565c0; min-height: 3.2em; line-height: 1.6; padding: 0 10px;"></div>
                    </div>
                @endif

                <!-- 新しい表彰状デザイン -->
                <div class="award-style-card" style="background: white; border: 4px solid #f8c98d; border-radius: 12px; padding: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); position: relative; margin-bottom: 20px;">
                    <!-- 小さい内側の線 -->
                    <div style="border: 2px solid #f0e6d6; border-radius: 8px; padding: 20px 10px; text-align: center;">
                        <div style="font-size: 35px; margin-bottom: 5px;">🏆</div>
                        <h3 style="color: #8c6046; font-size: 1.1rem; margin-bottom: 15px; font-weight: bold;">今日の表彰状</h3>
                        
                        <!-- 賞の名前 -->
                        <div style="display: inline-block; background-color: #dcedc8; padding: 6px 15px; border-radius: 4px; font-weight: bold; color: #33691e; margin-bottom: 15px; box-shadow: 0 2px 0 rgba(0,0,0,0.05);">
                            <h2 id="result_award_name" style="margin: 0; font-size: 1.15rem; line-height: 1.4;"></h2>
                        </div>
                        
                        <!-- AIからのコメント -->
                        <p id="result_award_comment" style="color: #5c4033; line-height: 1.8; text-align: left; font-size: 0.95rem; margin-bottom: 20px;"></p>
                        
                        <!-- 署名と日付 -->
                        <div style="color: #8c6046; font-size: 0.85rem; text-align: right; margin-top: 20px;">
                            <p id="award_date" style="margin-bottom: 3px; font-family: sans-serif;"></p>
                            <p>{{ $room_type === 'daijoubu' ? 'だいじょうぶの部屋のくまさんより' : 'しまじろうより' }}</p>
                        </div>
                    </div>
                </div>
                
                <hr style="border: none; border-top: 2px dashed #f0e6d6; margin: 25px 0 15px 0;">
                
                <h3 style="color: #5c4033; font-size: 1.05rem; margin-bottom: 15px; text-align: center;">🎤 インタビューのきろく</h3>
                
                <div style="margin-bottom: 20px; background: white; border-radius: 12px; border: 2px solid #f0e6d6; padding: 15px;">
                    <h4 style="margin-top: 0; color: #8c6046; font-size: 0.95rem; border-bottom: 1px dotted #ccc; padding-bottom: 5px;">【録音した音声】</h4>
                    <audio id="result_audio_player" controls style="width:100%; margin-top: 10px;"></audio>
                </div>

                <div id="result_transcription" style="text-align: left; max-height: 250px; overflow-y: auto; background: white; padding: 15px; border-radius: 12px; border: 2px solid #f0e6d6; font-size: 0.95rem; line-height: 1.6; color: #5c4033;">
                    <!-- 文字起こし結果が入る -->
                </div>

                <div style="display: flex; gap: 10px; justify-content: center; margin-top: 25px;">
                    <!-- gardenのボタンデザインにならって調整 -->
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
