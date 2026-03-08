@extends('layouts.garden')

@section('title', '設定 - コトノハ・ガーデン')

@section('content')
<div id="scene-profile" class="scene active" style="overflow-y: auto; padding: 20px 0 80px 0;">
    <h2 style="font-weight: bold; font-size: 1.2rem; color: #333; text-align: center; margin-bottom: 20px;">設定</h2>

    <!-- プロフィール情報 -->
    <div class="welcome-content" style="background: rgba(255, 255, 255, 0.9); padding: 20px; border-radius: 10px; width: 90%; max-width: 400px; margin: 0 auto 20px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="font-weight: bold; font-size: 1rem; color: #555; margin-bottom: 5px;">プロフィール情報</h3>
        <p style="font-size: 0.8rem; color: #777; margin-bottom: 15px;">お名前やメールアドレスを変更できます。</p>

        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div style="margin-bottom: 15px;">
                <label for="name" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">おなまえ</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->get('name')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <div style="margin-bottom: 15px;">
                <label for="email" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">メールアドレス</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between;">
                <button type="submit" class="btn-puni-small" style="background: #89c997; box-shadow: 0 4px 0 #5c9c6a;">保存する</button>

                @if (session('status') === 'profile-updated')
                    <span style="color: #666; font-size: 0.85rem; font-weight: bold;">保存しました</span>
                @endif
            </div>
        </form>
    </div>

    <!-- パスワード変更 -->
    <div class="welcome-content" style="background: rgba(255, 255, 255, 0.9); padding: 20px; border-radius: 10px; width: 90%; max-width: 400px; margin: 0 auto 20px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="font-weight: bold; font-size: 1rem; color: #555; margin-bottom: 5px;">パスワード変更</h3>
        <p style="font-size: 0.8rem; color: #777; margin-bottom: 15px;">安全のために定期的に変更しましょう。</p>

        <form method="post" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            <div style="margin-bottom: 15px;">
                <label for="current_password" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">現在のパスワード</label>
                <input id="current_password" type="password" name="current_password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <div style="margin-bottom: 15px;">
                <label for="password" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">新しいパスワード</label>
                <input id="password" type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <div style="margin-bottom: 15px;">
                <label for="password_confirmation" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">新しいパスワード (確認)</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between;">
                <button type="submit" class="btn-puni-small" style="background: #89c997; box-shadow: 0 4px 0 #5c9c6a;">変更する</button>

                @if (session('status') === 'password-updated')
                    <span style="color: #666; font-size: 0.85rem; font-weight: bold;">変更しました</span>
                @endif
            </div>
        </form>
    </div>

    <!-- ログアウト機能 -->
    <div class="welcome-content" style="background: rgba(255, 255, 255, 0.9); padding: 20px; border-radius: 10px; width: 90%; max-width: 400px; margin: 0 auto 20px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="font-weight: bold; font-size: 1rem; color: #555; margin-bottom: 5px;">ログアウト</h3>
        <p style="font-size: 0.8rem; color: #777; margin-bottom: 15px;">現在の端末からログアウトします。</p>

        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-puni-small" style="background: #6b7280; box-shadow: 0 4px 0 #4b5563;">ログアウト</button>
        </form>
    </div>

    <!-- アカウント削除 -->
    <div class="welcome-content" style="background: rgba(255, 255, 255, 0.9); padding: 20px; border-radius: 10px; width: 90%; max-width: 400px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="font-weight: bold; font-size: 1rem; color: #e3342f; margin-bottom: 5px;">アカウントの削除</h3>
        <p style="font-size: 0.8rem; color: #777; margin-bottom: 15px;">一度削除するとデータは元に戻せません。アカウントを削除するには現在のパスワードを入力してください。</p>

        <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('本当にアカウントを削除しますか？この操作は取り消せません。');">
            @csrf
            @method('delete')

            <div style="margin-bottom: 15px;">
                <label for="delete_password" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">パスワード</label>
                <input id="delete_password" type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <button type="submit" class="btn-puni-small" style="background: #e3342f; box-shadow: 0 4px 0 #cc1f1a;">アカウントを削除</button>
        </form>
    </div>
</div>
@endsection
