@extends('layouts.garden')

@section('title', 'コトノハ・ガーデン - Welcome')

@section('content')
    @guest
        <div id="scene-title" class="scene active">
            <div class="title-content">
                <h1 class="logo-text">パパママあのね！<br><span>コトノハ・アルバム</span></h1>
                
                {{-- jQueryで「はじめる」ボタンを押した後にログイン/登録リンクを表示させる --}}
                <div id="start-btn-container">
                    <button id="btn-start" class="btn-puni">はじめる</button>
                </div>
                
                <div id="auth-links" style="display: none; margin-top: 20px;">
                    <a href="{{ route('login') }}" class="btn-puni-small" style="display: block; margin-bottom: 15px; text-decoration: none;">ログイン</a>
                    <a href="{{ route('register') }}" class="btn-puni-small" style="background: #2563eb; display: block; text-decoration: none;">はじめてのとうろく</a>
                </div>
            </div>
        </div>
    @endguest

    @auth
        <div id="scene-welcome" class="scene active">
           <div class="welcome-content">
              <div class="large-char">
                <img src="{{ asset('img/Simasmile.jpg') }}" alt="しまじろう">
               </div> 
              <div class="welcome-bubble">
                <p id="welcome-text">おかえりなさい、{{ Auth::user()->name }}さん！</p>
             </div>
              <a href="{{ route('garden') }}" id="btn-to-home" class="btn-puni-small" style="display: inline-block; text-decoration: none;">コトノハ・ガーデンへいく</a>
              <br>
              <a href="{{ route('album.index') }}" class="link-sub-album" style="display: inline-block; margin-top: 20px;">コトノハ・アルバムを聴く</a>
            </div>
         </div>
    @endauth
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    @guest
    $('#btn-start').on('click', function(e) {
        e.preventDefault();
        $('#start-btn-container').fadeOut(300, function() {
            $('#auth-links').fadeIn(300);
        });
    });
    @endguest
});
</script>
@endpush
