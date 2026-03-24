@extends('layouts.garden')

@section('title', 'コトノハ・ガーデン')

@section('content')
<div id="scene-home" class="scene active">
    <div class="char-welcome-area">
        <div class="char-wrapper">
            <div class="char-image">
                <img src="{{ asset('img/Simasmile.jpg') }}" alt="キャラクター">
            </div>
            <div class="char-bubble-main">
                <p id="home-char-say">
                    ようこそ！コトノハ・ガーデンへ！<br>
                    たくさんおはなししよう！
                </p>
            </div>
        </div>
    </div>
    
    <!-- 家族メンバー一覧は削除されました -->


    <main class="garden-map">
        <div class="map-content">
            <div class="room left" data-room="interview" data-url="{{ route('interview.create') }}">
                <div class="room-icon-container">
                    <img src="{{ asset('img/interview.png') }}" alt="インタビュー">
                </div>
                <span class="room-name">わくわくインタビューのへや</span>
            </div>

            <div class="room right" data-room="kirari" data-url="{{ route('kirari.create') }}">
                <div class="room-icon-container">
                    <img src="{{ asset('img/kirari.png') }}" alt="キラリ">
                </div>
                <span class="room-name">きょうのキラリ☆のへや</span>
            </div>

            <div class="room left" data-room="thanks" data-url="{{ route('arigatou.create') }}">
                <div class="room-icon-container">
                    <img src="{{ asset('img/thankyou.png') }}" alt="ありがとう">
                </div>
                <span class="room-name">パパママありがとう💛のへや</span>
            </div>

            <div class="room right" data-room="quiz" data-url="{{ route('quiz.create') }}">
                <div class="room-icon-container">
                    <img src="{{ asset('img/quiz.png') }}" alt="クイズ">
                </div>
                <span class="room-name">くいずのへや</span>
            </div>

            <div class="room left" data-room="daijyobu" data-url="{{ route('daijoubu.create') }}">
                <div class="room-icon-container">
                    <img src="{{ asset('img/mistake.png') }}" alt="だいじょうぶ">
                </div>
                <span class="room-name">だいじょうぶのへや</span>
            </div>

            <div class="room right" data-room="timeletter" data-url="{{ route('timeletter.create') }}">
                <div class="room-icon-container">
                    <img src="{{ asset('img/timeletter.png') }}" alt="たいむれたー">
                </div>
                <span class="room-name">タイムレターのへや</span>
            </div>

        </div>
    </main> 
</div> 
@endsection
