@extends('layouts.garden')

@section('title', 'ありがとうのへや - 設定')

@section('content')
<link rel="stylesheet" href="{{ asset('css/arigatou.css') }}">

<div id="scene-arigatou-create" class="scene active arigatou-bg">
    <main class="garden-map" style="padding: 20px 0;">
        <div class="arigatou-header">
            <h1 style="font-size: 1.8rem; margin-bottom: 5px;">💖 ありがとうのへや 💖</h1>
            <p>だれに「ありがとう」を つたえる？</p>
        </div>

        <div class="garden-illustration-container">
            <img src="{{ asset('img/thankyou.png') }}" class="garden-illustration" alt="ありがとうのへや" style="width: 50%; margin: 0 auto; display: block;">
        </div>

        @if($speakers->isEmpty())
            <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; color: #856404; padding: 15px; margin: 0 auto 20px auto; border-radius: 12px; max-width: 90%;">
                <p>あれ？まだ家族の情報が登録されていないみたい。</p>
                <a href="{{ route('speakers.create') }}" style="font-weight: bold; text-decoration: underline;">ここから新しい家族を追加してね！</a>
            </div>
        @else
            <form action="{{ route('interview.show') }}" method="POST" class="arigatou-card" style="margin: 0 auto 40px auto; max-width: 90%;">
                @csrf
                <input type="hidden" name="room_type" value="arigatou">
                
                <div class="arigatou-guidance">
                    <strong>📢 おくるまえの おやくそく：</strong><br>
                    1. 〇〇さん、ありがとう！ と よびかけてね<br>
                    2. ありがとうの 理由や 気持ちを おはなししてね<br>
                    3. さいごに、もういちど「ありがとう！」と言っておしまいだよ
                </div>

                <!-- ありがとうをもらう人 -->
                <div style="margin-bottom: 20px; text-align: left;">
                    <label for="interviewee_id" style="display: block; font-weight: bold; margin-bottom: 8px; color: #5c4033;">🎁 ありがとうをもらう人（今日の主役）</label>
                    <select name="interviewee_id" id="interviewee_id" style="width: 100%; padding: 12px; border: 2px solid var(--arigatou-pink); border-radius: 12px; font-family: 'Kiwi Maru', serif;" required>
                        <option value="" disabled selected>えらんでね</option>
                        @foreach($speakers as $speaker)
                            <option value="{{ $speaker->id }}">
                                {{ $speaker->name }} ({{ $speaker->role }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- ありがとうをおくる人 -->
                <div style="margin-bottom: 25px; text-align: left;">
                    <label for="interviewer_id" style="display: block; font-weight: bold; margin-bottom: 8px; color: #5c4033;">💌 ありがとうをおくる人</label>
                    <select name="interviewer_id" id="interviewer_id" style="width: 100%; padding: 12px; border: 2px solid var(--arigatou-pink); border-radius: 12px; font-family: 'Kiwi Maru', serif;" required>
                        <option value="" disabled selected>えらんでね</option>
                        @foreach($speakers as $speaker)
                            <option value="{{ $speaker->id }}">
                                {{ $speaker->name }} ({{ $speaker->role }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 質問の選択 (固定) -->
                <div style="margin-bottom: 25px; text-align: left;">
                    <label style="display: block; font-weight: bold; margin-bottom: 8px; color: #5c4033;">💬 こんかい おはなしすること</label>
                    <div style="background: rgba(252, 228, 236, 0.4); padding: 15px; border-radius: 12px;">
                        <input type="hidden" name="questions[]" value="きょうのありがとう">
                        <span style="font-weight: bold; color: #d81b60;">✨ きょうのありがとう ✨</span>
                    </div>
                </div>

                <div style="text-align: center;">
                    <button type="submit" class="btn-puni" style="width: 100%; background: linear-gradient(135deg, #f06292 0%, #ec407a 100%); box-shadow: 0 6px 0 #c2185b; color: white;">
                        ありがとうを つたえにいく 🌸✨
                    </button>
                </div>
            </form>
        @endif
    </main>
</div>
@endsection
