@extends('layouts.garden')

@section('title', '運営からのお知らせ')

@section('content')
<div id="scene-unei" class="scene active">
    <main class="garden-map" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; min-height: 100%;">
        <div class="card" style="width: 100%; max-width: 500px; padding: 30px; border-radius: 20px;">
            
            <h2 style="color: var(--text-main); margin-bottom: 25px; font-size: 1.5rem; text-align: center; border-bottom: 2px solid #f0e6d6; padding-bottom: 15px;">
                📢 運営からのお知らせ
            </h2>
            
            <div style="padding: 10px; text-align: left;">
                <div style="background: #fdfbf7; padding: 20px; border-radius: 12px; border-left: 5px solid #d7ccc8;">
                    <p style="color: #5c4033; line-height: 1.8; margin: 0;">
                        <strong>コトノハガーデンへようこそ！</strong><br><br>
                        ここではアプリのアップデート情報や、家族の対話をもっと楽しくするヒントをお届けします。
                    </p>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
