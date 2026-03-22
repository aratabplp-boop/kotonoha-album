@extends('layouts.garden')

@section('title', 'コトノハアルバム')

@section('content')
<link rel="stylesheet" href="{{ asset('css/album.css') }}">
<link rel="stylesheet" href="{{ asset('css/interview.css') }}">
<link rel="stylesheet" href="{{ asset('css/arigatou.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Kiwi+Maru:wght@300;400;500&display=swap" rel="stylesheet">

<div class="album-bg">
    <div class="album-container" style="padding-bottom: 80px;">
        <header style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #6d4c41; font-size: 1.8rem; margin: 0;">📖 コトノハアルバム</h1>
            <p style="color: #8d6e63; margin-top: 5px;">かぞくの おもいでの きろく</p>
        </header>

        <!-- フィルタバー -->
        <form action="{{ route('album.index') }}" method="GET" class="filter-bar">
            <select name="speaker_id" class="filter-select">
                <option value="">だれの おはなし？</option>
                @foreach($speakers as $speaker)
                    <option value="{{ $speaker->id }}" {{ request('speaker_id') == $speaker->id ? 'selected' : '' }}>
                        {{ $speaker->name }}
                    </option>
                @endforeach
            </select>
            <select name="room_type" class="filter-select">
                <option value="">どこの おへや？</option>
                <option value="interview" {{ request('room_type') == 'interview' ? 'selected' : '' }}>インタビュー</option>
                <option value="daijoubu" {{ request('room_type') == 'daijoubu' ? 'selected' : '' }}>だいじょうぶ</option>
                <option value="arigatou" {{ request('room_type') == 'arigatou' ? 'selected' : '' }}>ありがとう</option>
            </select>
            <button type="submit" class="filter-btn">しらべる</button>
        </form>

        <!-- ログリスト -->
        <div class="album-list">
            @if(count($items) > 0)
                @foreach($items as $item)
                    @php
                        $roomIcon = asset('img/interview.png');
                        if($item->room_type === 'daijoubu') $roomIcon = asset('img/mistake.png');
                        elseif($item->room_type === 'arigatou') $roomIcon = asset('img/thankyou.png');
                    @endphp
                    <div class="album-item">
                        <img src="{{ $roomIcon }}" alt="icon" class="speaker-icon">
                        <div class="log-content">
                            <span class="room-tag tag-{{ $item->room_type }}">
                                {{ $item->room_type === 'interview' ? 'わくわくインタビュー' : ($item->room_type === 'daijoubu' ? 'だいじょうぶ' : 'ありがとう') }}
                            </span>
                            <div class="log-summary" 
                                 onclick="showDetail(event, {{ $item->id }})"
                                 data-json='@json($item)'>
                                {{ $item->award_name }}
                            </div>
                            <div class="log-date">
                                <!-- App TZ: {{ config('app.timezone') }} -->
                                {{ $item->created_at->timezone('Asia/Tokyo')->format('Y.m.d H:i') }}
                            </div>
                        </div>
                        <button class="fav-btn {{ $item->is_favorite ? 'active' : '' }}" 
                                onclick="toggleFavorite(event, {{ $item->id }}, '{{ route('album.toggle-favorite', $item->id) }}')">
                            {{ $item->is_favorite ? '★' : '☆' }}
                        </button>
                    </div>
                @endforeach
            @else
                <div style="text-align: center; padding: 50px; color: #8d6e63;">
                    まだ きろくが ありません。
                </div>
            @endif
        </div>
    </div>
</div>

<!-- 詳細モーダル -->
<div id="detail_modal" class="album-modal-overlay" onclick="closeModal(event)">
    <div class="album-modal-content" onclick="event.stopPropagation()">
        <button class="modal-close" onclick="closeModal()">×</button>
        <div id="modal_visual_area"></div>
        
        <div id="modal_audio_area" style="margin-top: 20px; background: #f5f5f5; padding: 15px; border-radius: 12px; display: none;">
            <p style="margin-top:0; font-size: 0.9rem; color: #666;">🎙️ おはなしを きく</p>
            <audio id="modal_audio_player" controls style="width: 100%;"></audio>
        </div>

        <div id="modal_transcription" style="margin-top: 20px; text-align: left; padding: 15px; background: #fffcf5; border-radius: 12px; border: 1px solid #eee; font-size: 0.9rem; max-height: 300px; overflow-y: auto;">
            <!-- 文字起こし全文 -->
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function toggleFavorite(event, id, url) {
        event.stopPropagation();
        const btn = event.currentTarget;
        
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const isFavorite = !!data.is_favorite;
                btn.classList.toggle('active', isFavorite);
                btn.textContent = isFavorite ? '★' : '☆';
            }
        })
        .catch(err => console.error("Favorite toggle failed:", err));
}

    function showDetail(event, id) {
        const item = event.currentTarget;
        const log = JSON.parse(item.getAttribute('data-json'));
        const visualArea = $("#modal_visual_area");
        const transArea = $("#modal_transcription");
        const audioPlayer = document.getElementById("modal_audio_player");
        const audioArea = $("#modal_audio_area");

        visualArea.empty();
        transArea.empty();
        audioPlayer.src = `{{ asset('storage') }}/${log.audio_path}`;
        audioArea.show();

        // 録音がある場合は自動再生
        audioPlayer.play().catch(e => console.log("Auto-play blocked"));

        // 文字起こしの表示
        if (log.transcription_json) {
            log.transcription_json.forEach(t => {
                transArea.append(`<p><strong>${t.speaker}:</strong> ${t.text}</p>`);
            });
        }

        // 部屋タイプに応じたビジュアル再現
        if (log.room_type === 'interview') {
            visualArea.append(`
                <div style="text-align: center; margin-bottom: 10px;">
                    <img src="{{ asset('img/Simasmile.jpg') }}" style="width: 80px;" alt="しまじろう">
                </div>
                <div class="award-container" style="transform: scale(0.8); margin-top: -30px;">
                    <div class="award-frame">
                        <div class="award-content">
                            <h2 class="award-title">${log.award_name}</h2>
                            <p class="award-target">${log.interviewee?.name || 'あなた'} どの</p>
                            <p class="award-comment">${log.award_comment}</p>
                            <p style="text-align: right; font-size: 0.8rem; margin-top: 10px; color: #8c6046;">しまじろうより</p>
                        </div>
                    </div>
                </div>
            `);
        } else if (log.room_type === 'daijoubu') {
            visualArea.append(`
                <div style="text-align: center; padding: 20px;">
                    <img src="{{ asset('img/mistake.png') }}" style="width: 100px; margin-bottom: 20px;">
                    <h2 style="color: #5c4033;">${log.award_name}</h2>
                    <p style="background: #fff9c4; padding: 15px; border-radius: 12px;">${log.award_comment}</p>
                </div>
            `);
        } else if (log.room_type === 'arigatou') {
            visualArea.append(`
                <div style="padding: 20px;">
                    <div class="stamp-container stamp-active" style="transform: scale(0.6); opacity: 1; position: relative;">
                        <div class="stamp-circle">
                            <div class="stamp-keyword" style="font-size: 1.2rem; padding: 0 15px; line-height: 1.4;">${log.award_name}</div>
                        </div>
                    </div>
                    <div class="arigatou-message-card" style="display: block; margin-top: 20px; box-shadow: none; border: 1px solid #eee;">
                        <p>${log.award_comment}</p>
                    </div>
                </div>
            `);
        }

        $("#detail_modal").css('display', 'flex');
    }

    function closeModal() {
        $("#detail_modal").hide();
        document.getElementById("modal_audio_player").pause();
    }
</script>
@endpush
