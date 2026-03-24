@extends('layouts.garden')

@section('title', 'くいずのへや')

@section('content')
<div id="scene-quiz" class="scene active">
    <main class="garden-map" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; min-height: 100%;">
        <div class="card" style="width: 100%; max-width: 400px; padding: 30px; text-align: center;">
            <div style="margin-bottom: 25px;">
                <img src="{{ asset('img/quiz.png') }}" alt="家族クイズ" style="width: 120px; height: auto;">
            </div>
            
            <h2 style="color: #689f38; margin-bottom: 20px; font-size: 1.5rem;">❓ くいずのへや ❓</h2>
            
            <div style="text-align: left; line-height: 1.8; color: var(--text-main); background: #f1f8e9; padding: 20px; border-radius: 12px; border: 1px dashed #c5e1a5;">
                いま、いちばんきょうみがあるテーマで、クイズをつくるよ。かぞくだけのオリジナルもんだいにもちょうせん！
            </div>

            <p style="margin-top: 30px; color: #9e9e9e; font-size: 0.85rem;">
                （このへやはげんざいじゅんびちゅうです。おたのしみに！）
            </p>
        </div>
    </main>
</div>
@endsection
