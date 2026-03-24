@extends('layouts.garden')

@section('title', 'きょうのキラリ☆のへや')

@section('content')
<div id="scene-kirari" class="scene active">
    <main class="garden-map" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; min-height: 100%;">
        <div class="card" style="width: 100%; max-width: 400px; padding: 30px; text-align: center;">
            <div style="margin-bottom: 25px;">
                <img src="{{ asset('img/kirari.png') }}" alt="今日のキラリ" style="width: 120px; height: auto;">
            </div>
            
            <h2 style="color: var(--accent-color); margin-bottom: 20px; font-size: 1.5rem;">✨ きょうのキラリ☆のへや ✨</h2>
            
            <div style="text-align: left; line-height: 1.8; color: var(--text-main); background: #fffcf5; padding: 20px; border-radius: 12px; border: 1px dashed #f0e6d6;">
                きょう、いちばんかがやいていたことを、おたがいにほめたたえます。まいにちのキラリ☆を言葉にしよう
            </div>

            <p style="margin-top: 30px; color: #9e9e9e; font-size: 0.85rem;">
                （このへやはげんざいじゅんびちゅうです。おたのしみに！）
            </p>
        </div>
    </main>
</div>
@endsection
