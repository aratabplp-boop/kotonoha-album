@extends('layouts.garden')

@section('title', 'かぞくメンバーの管理 - コトノハ・ガーデン')

@section('content')
<div id="scene-speakers" class="scene active" style="overflow-y: auto; padding: 20px 0 80px 0;">
    <div class="char-welcome-area">
        <div class="char-wrapper">
            <div class="char-image">
                <img src="{{ asset('img/Simasmile.jpg') }}" alt="しまじろう">
            </div>
            <div class="char-bubble-main">
                <p>
                    いっしょに お話しする<br>
                    かぞくの メンバーを 登録してね！
                </p>
            </div>
        </div>
    </div>

    <div class="card" style="margin: 0 auto 20px auto; width: 90%; max-width: 600px; padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; color: #6d4c41;">👪 かぞくのメンバー</h3>
            <a href="{{ route('speakers.create') }}" class="btn-puni-small" style="background: #89c997; box-shadow: 0 4px 0 #5c9c6a; text-decoration: none; font-size: 0.8rem;">＋ 追加する</a>
        </div>

        @if(session('status'))
            <div style="background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                {{ session('status') }}
            </div>
        @endif

        <div class="speaker-list">
            @if(count($speakers) > 0)
                @foreach ($speakers as $speaker)
                    <div style="display: flex; align-items: center; background: #fff; border: 1px solid #f0e6d6; border-radius: 12px; padding: 12px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.03);">
                        <div style="width: 50px; height: 50px; border-radius: 25px; overflow: hidden; margin-right: 15px; border: 2px solid #f0e6d6;">
                            @if($speaker->icon_path)
                                <img src="{{ Storage::url($speaker->icon_path) }}" alt="{{ $speaker->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; background: #eee; display: flex; align-items: center; justify-content: center; color: #999; font-weight: bold;">
                                    {{ mb_substr($speaker->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: bold; color: #333;">{{ $speaker->name }}</div>
                            <div style="font-size: 0.8rem; color: #888;">{{ $speaker->role }}</div>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('speakers.edit', $speaker) }}" class="btn-puni-small" style="background: #a5d6a7; padding: 5px 12px; font-size: 0.75rem; text-decoration: none;">編集</a>
                            <form action="{{ route('speakers.destroy', $speaker) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-puni-small" style="background: #ef9a9a; padding: 5px 12px; font-size: 0.75rem;">けす</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @else
                <div style="text-align: center; padding: 30px; color: #999;">
                    まだメンバーが いません。
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
