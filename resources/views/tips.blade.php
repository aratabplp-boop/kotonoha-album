@extends('layouts.garden')

@section('title', '達人Tips - コトノハ・ガーデン')

@section('content')
<style>
    .tips-scroll-area {
        flex: 1;
        overflow-y: auto;
        padding: 20px 15px 100px 15px; /* 下部にフッター分の余白 */
        background: var(--bg-main);
        -webkit-overflow-scrolling: touch;
    }
    
    /* カード全体のスタイル */
    .tip-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(92, 64, 51, 0.05);
        border: 2px solid #f0e6d6;
        position: relative;
        overflow: hidden;
    }

    .tip-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
        border-bottom: 2px dashed #f0e6d6;
        padding-bottom: 10px;
    }

    .tip-icon {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }

    .tip-title {
        font-size: 1.1rem;
        font-weight: 500;
        color: var(--text-main);
        margin: 0;
    }

    /* 箇条書きのスタイル */
    .tip-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .tip-list li {
        position: relative;
        padding-left: 25px;
        margin-bottom: 12px;
        line-height: 1.6;
        font-size: 0.95rem;
        color: #6d4c41;
    }

    .tip-list li::before {
        content: "⭐";
        position: absolute;
        left: 0;
        font-size: 0.8rem;
        top: 2px;
    }

    /* 近日公開予定のスタイル */
    .coming-soon-section {
        margin-top: 30px;
        padding: 20px;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 15px;
        border: 1px dashed #d2b48c;
    }

    .coming-soon-title {
        font-size: 1rem;
        font-weight: bold;
        color: #8d6e63;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .coming-soon-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .coming-soon-item {
        padding: 10px 0;
        border-bottom: 1px solid rgba(210, 180, 140, 0.2);
        color: #6d4c41;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .coming-soon-item:hover {
        color: #f19072;
        padding-left: 5px;
    }

    .coming-soon-item::before {
        content: "📝";
        font-size: 0.8rem;
    }

    /* 各セクションのアクセントカラー */
    .card-interview { background-color: #fff9f0; border-color: #ffe0b2; }
    .card-arigatou { background-color: #fff5f7; border-color: #f8bbd0; }
    .card-daijoubu { background-color: #f0f4ff; border-color: #c5cae9; }

    .page-header {
        text-align: center;
        padding: 20px 0 10px 0;
    }

    .page-header h1 {
        font-size: 1.4rem;
        color: var(--text-main);
        margin: 0;
    }
    .page-header p {
        font-size: 0.85rem;
        color: #8d6e63;
        margin-top: 5px;
    }
</style>

<div id="scene-tips" class="scene active">
    <div class="tips-scroll-area">
        <header class="page-header">
            <h1>🏆 コトノハの達人たちの知恵</h1>
            <p>コトノハの達人たちがTipsを紹介していくよ</p>
            <p style="color: #f19072; font-weight: bold; margin-top: 10px;">✨ 毎日更新するからチェックしてね！ ✨</p>
        </header>

        <!-- 今日のお題 -->
        <div class="tip-card card-interview">
            <div class="tip-card-header">
                <img src="{{ asset('img/interview.png') }}" class="tip-icon" alt="インタビュー">
                <h2 class="tip-title">今日のお題 (Today's Topic)</h2>
            </div>
            <ul class="tip-list">
                <li>きょう、一番たのしかったことは？</li>
                <li>あした、やってみたいことは？</li>
                <li>いま、一番すきな遊びは何？</li>
            </ul>
        </div>

        <!-- ありがとうのコツ -->
        <div class="tip-card card-arigatou">
            <div class="tip-card-header">
                <img src="{{ asset('img/thankyou.png') }}" class="tip-icon" alt="ありがとう">
                <h2 class="tip-title">ありがとうを伝えるコツ (Tips for Thank You)</h2>
            </div>
            <ul class="tip-list">
                <li>「〇〇さん、ありがとう」と名前を呼ぼう</li>
                <li>「〇〇してくれて嬉しかった」と具体的に伝えよう</li>
                <li>目を見て、笑顔で伝えよう</li>
            </ul>
        </div>

        <!-- だいじょうぶの魔法 -->
        <div class="tip-card card-daijoubu">
            <div class="tip-card-header">
                <img src="{{ asset('img/mistake.png') }}" class="tip-icon" alt="だいじょうぶ">
                <h2 class="tip-title">だいじょうぶの魔法 (Magic of It's Okay)</h2>
            </div>
            <ul class="tip-list">
                <li>「そっかー、大変だったね」とまずは受け止めよう</li>
                <li>深呼吸して、ゆっくりお話ししよう</li>
                <li>最後は「〇〇だから、だいじょうぶ！」で締めくくろう</li>
            </ul>
        </div>

        <!-- 今後の予定カード (Kirari, Quiz, TimeLetter) -->
        <div style="margin-top: 40px; border-top: 1px solid #f0e6d6; padding-top: 20px;">
            <p style="text-align: center; color: #8d6e63; font-size: 0.9rem; margin-bottom: 20px;">🌈 これから登場するお部屋のTips</p>
            
            <div class="tip-card" style="opacity: 0.7; background: #fafafa;">
                <div class="tip-card-header">
                    <img src="{{ asset('img/kirari.png') }}" class="tip-icon" alt="キラリ" style="filter: grayscale(0.5);">
                    <h2 class="tip-title">きょうのキラリ☆のへや</h2>
                </div>
                <p style="font-size: 0.9rem; color: #8d6e63; text-align: center; margin: 10px 0;">へやがオープンしたらTipsも掲載するよ</p>
            </div>

            <div class="tip-card" style="opacity: 0.7; background: #fafafa;">
                <div class="tip-card-header">
                    <img src="{{ asset('img/quiz.png') }}" class="tip-icon" alt="クイズ" style="filter: grayscale(0.5);">
                    <h2 class="tip-title">くいずのへや</h2>
                </div>
                <p style="font-size: 0.9rem; color: #8d6e63; text-align: center; margin: 10px 0;">へやがオープンしたらTipsも掲載するよ</p>
            </div>

            <div class="tip-card" style="opacity: 0.7; background: #fafafa; margin-bottom: 20px;">
                <div class="tip-card-header">
                    <img src="{{ asset('img/timeletter.png') }}" class="tip-icon" alt="タイムレター" style="filter: grayscale(0.5);">
                    <h2 class="tip-title">タイムレターのへや</h2>
                </div>
                <p style="font-size: 0.9rem; color: #8d6e63; text-align: center; margin: 10px 0;">へやがオープンしたらTipsも掲載するよ</p>
            </div>

            <!-- 近日公開予定 -->
            <div class="coming-soon-section" style="margin-bottom: 50px;">
                <p class="coming-soon-title">📢 近日公開予定！</p>
                <div class="coming-soon-list">
                    <div class="coming-soon-item">モニターママのインタビュー事例</div>
                    <div class="coming-soon-item">保育園で「だいじょうぶのへや」やってみた！</div>
                    <div class="coming-soon-item">こどもちゃれんじ編集長が「ありがとうのへや」の素敵なコトノハ事例を紹介！</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
