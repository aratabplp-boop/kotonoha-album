@extends('layouts.garden')

@section('title', ($room_type === 'daijoubu' ? 'だいじょうぶのへや' : 'わくわくインタビューの部屋') . ' - 話者選択')

@section('content')
<div id="scene-interview" class="scene active">
    <div class="char-welcome-area">
        <div class="char-wrapper">
            <div class="char-image">
                <img src="{{ asset('img/Simasmile.jpg') }}" alt="キャラクター">
            </div>
            <div class="char-bubble-main">
                <p>
                    @if($room_type === 'daijoubu')
                        🧸 失敗は、成長のチャンスだよ！<br>
                        クマさんと一緒に、お子さまの話を優しく聞いてあげよう。
                    @else
                        だれとお話しする？<br>
                        インタビューアーと回答者を選んでね！
                    @endif
                </p>
            </div>
        </div>
    </div>

                    @if($speakers->isEmpty())
                        <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; color: #856404; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                            <p>あれ？まだ家族の情報が登録されていないみたい。</p>
                            <a href="{{ route('speakers.create') }}" style="font-weight: bold; text-decoration: underline;">ここから新しい家族を追加してね！</a>
                        </div>
                    @else
                        <!-- カードレイアウト化（Garden仕様） -->
                        <form action="{{ route('interview.show') }}" method="POST" class="card" style="margin: 0 auto 20px auto; padding: 20px; max-width: 90%;">
                            @csrf
                            <input type="hidden" name="room_type" value="{{ $room_type }}">
                            
                            <h3 style="text-align: center; margin-bottom: 20px; color: var(--accent-color);">
                                @if($room_type === 'daijoubu')
                                    🧸 だいじょうぶの設定 🧸
                                @else
                                    ✨ インタビューの設定 ✨
                                @endif
                            </h3>

                            <!-- インタビュアー -->
                            <div style="margin-bottom: 20px; text-align: left;">
                                <label for="interviewer_id" style="display: block; font-weight: 500; margin-bottom: 8px;">🗣️ 質問する人（インタビューアー）</label>
                                <select name="interviewer_id" id="interviewer_id" style="width: 100%; padding: 10px; border: 2px solid #f0e6d6; border-radius: 8px; font-family: 'Kiwi Maru', serif;" required>
                                    <option value="" disabled selected>えらんでね</option>
                                    @foreach($speakers as $speaker)
                                        <option value="{{ $speaker->id }}">
                                            {{ $speaker->name }} ({{ $speaker->role }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- 回答者 -->
                            <div style="margin-bottom: 20px; text-align: left;">
                                <label for="interviewee_id" style="display: block; font-weight: 500; margin-bottom: 8px;">⭐ こたえる人（今日の主役！）</label>
                                <select name="interviewee_id" id="interviewee_id" style="width: 100%; padding: 10px; border: 2px solid #f0e6d6; border-radius: 8px; font-family: 'Kiwi Maru', serif;" required>
                                    <option value="" disabled selected>えらんでね</option>
                                    @foreach($speakers as $speaker)
                                        <option value="{{ $speaker->id }}">
                                            {{ $speaker->name }} ({{ $speaker->role }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @if($room_type === 'daijoubu')
                                <!-- 質問の選択 (固定) -->
                                <div style="margin-bottom: 20px; text-align: left;">
                                    <label style="display: block; font-weight: 500; margin-bottom: 8px;">💬 きくことはこれだよ！</label>
                                    <div style="background: rgba(240, 230, 214, 0.3); padding: 10px; border-radius: 8px; font-size: 0.95rem;">
                                        <label style="display: block; margin-bottom: 0px;">
                                            <input type="hidden" name="questions[]" value="さいきん、ちょっと失敗しちゃったことはある？">
                                            ✅ さいきんのしっぱいだん
                                        </label>
                                    </div>
                                    <div style="margin-top: 15px; background: #e3f2fd; padding: 12px; border-radius: 8px; font-size: 0.85rem; color: #1976d2;">
                                        <strong>🧸 クマさんからのアドバイス：</strong><br>
                                        「そっかー」「それは大変だったね」って、まずはそのまま受け止めてあげてね。
                                        最後は「〇〇だから、だいじょうぶ！」って締めくくってあげよう！
                                    </div>
                                </div>
                            @else
                                <!-- 質問の選択 (select.phpからの移植) -->
                                <div style="margin-bottom: 20px; text-align: left;">
                                    <label style="display: block; font-weight: 500; margin-bottom: 8px;">💬 ききたい内容をチェックしてね！</label>
                                    <div style="background: rgba(240, 230, 214, 0.3); padding: 10px; border-radius: 8px; font-size: 0.95rem;">
                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="checkbox" name="questions[]" value="きょう一番たのしかったことは？" style="transform: scale(1.2); margin-right: 5px;"> 今日の楽しかったこと
                                        </label>
                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="checkbox" name="questions[]" value="きょう、がんばったことは何ですか？" style="transform: scale(1.2); margin-right: 5px;"> 今日がんばったこと
                                        </label>
                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="checkbox" name="questions[]" value="いま一番好きな遊びは何ですか？" style="transform: scale(1.2); margin-right: 5px;"> 好きな遊び
                                        </label>
                                        <label style="display: block; cursor: pointer;">
                                            <input type="checkbox" name="questions[]" value="あしたやりたいことは何ですか？" style="transform: scale(1.2); margin-right: 5px;"> 明日やりたいこと
                                        </label>
                                    </div>
                                </div>

                                <!-- 質問のヒント -->
                                <div style="margin-bottom: 25px; text-align: left;">
                                    <label for="free_input" style="display: block; font-weight: 500; margin-bottom: 8px;">📝 その他に聞きたいこと（アドリブ用）:</label>
                                    <textarea name="free_input" id="free_input" rows="3" style="width: 100%; padding: 10px; border: 2px solid #f0e6d6; border-radius: 8px; font-family: 'Kiwi Maru', serif;" placeholder="例：好きな食べ物は？ 最近楽しかったことは？"></textarea>
                                </div>
                            @endif

                            <div style="text-align: center;">
                                <button type="submit" class="btn-puni" style="width: 100%;">
                                    @if($room_type === 'daijoubu')
                                        だいじょうぶのへやへすすむ 🧸✨
                                    @else
                                        インタビュー室へすすむ 🚪✨
                                    @endif
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
