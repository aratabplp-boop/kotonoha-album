@extends('layouts.garden')

@section('title', 'タイムレターのへや')

@section('content')
<div id="scene-timeletter" class="scene active">
    <main class="garden-map" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; min-height: 100%;">
        <div class="card" style="width: 100%; max-width: 400px; padding: 30px; text-align: center;">
            <div style="margin-bottom: 25px;">
                <img src="{{ asset('img/timeletter.png') }}" alt="タイムレター" style="width: 120px; height: auto;">
            </div>
            
            <h2 style="color: #0288d1; margin-bottom: 20px; font-size: 1.5rem;">✉️ タイムレターのへや ✉️</h2>
            
            <div style="text-align: left; line-height: 1.8; color: var(--text-main); background: #e1f5fe; padding: 20px; border-radius: 12px; border: 1px dashed #b3e5fc;">
                みらいのかぞくへのメッセージをふきこむよ
            </div>

            <p style="margin-top: 30px; color: #9e9e9e; font-size: 0.85rem;">
                （このへやはげんざいじゅんびちゅうです。おたのしみに！）
            </p>
        </div>
    </main>
</div>
@endsection
