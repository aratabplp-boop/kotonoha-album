@extends('layouts.garden')

@section('title', '達人Tips')

@section('content')
<div id="scene-tips" class="scene active">
    <main class="garden-map" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; min-height: 100%;">
        <div class="card" style="width: 100%; max-width: 500px; padding: 30px; border-radius: 20px;">
            
            <h2 style="color: var(--text-main); margin-bottom: 25px; font-size: 1.5rem; text-align: center; border-bottom: 2px solid #f0e6d6; padding-bottom: 15px;">
                🏆 コトノハの達人たちの知恵
            </h2>
            
            <div style="padding: 10px; text-align: left;">
                <div style="background: #fdfbf7; padding: 20px; border-radius: 12px; border-left: 5px solid #ffca28;">
                    <p style="color: #5c4033; line-height: 1.8; margin: 0;">
                        コトノハの達人たちがTipsを紹介していくよ
                    </p>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
