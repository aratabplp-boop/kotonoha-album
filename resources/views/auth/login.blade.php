@extends('layouts.garden')

@section('title', 'ログイン - コトノハ・ガーデン')

@section('content')
<div id="scene-login" class="scene active" style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
    <div class="welcome-content" style="background: rgba(255, 255, 255, 0.9); padding: 20px; border-radius: 10px; width: 90%; max-width: 350px;">
        <h2 style="font-weight: bold; font-size: 1.2rem; color: #333; margin-bottom: 20px; text-align: center;">ログインして入る</h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div style="margin-bottom: 15px;">
                <label for="email" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">メールアドレス</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <!-- Password -->
            <div style="margin-bottom: 15px;">
                <label for="password" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">パスワード</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->get('password')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <!-- Remember Me -->
            <div style="margin-bottom: 20px;">
                <label for="remember_me" style="display: flex; align-items: center; font-size: 0.9rem; color: #555;">
                    <input id="remember_me" type="checkbox" name="remember" style="margin-right: 8px;">
                    <span>ログインしたままにする</span>
                </label>
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn-puni-small" style="width: 100%; border: none;">ログイン</button>
            </div>
            
            @if (Route::has('password.request'))
                <div style="text-align: center; margin-top: 15px;">
                    <a href="{{ route('password.request') }}" style="font-size: 0.85rem; color: #666; text-decoration: underline;">パスワードを忘れた方</a>
                </div>
            @endif

            <div style="text-align: center; margin-top: 15px;">
                <a href="{{ route('home') }}" style="font-size: 0.85rem; color: #666; text-decoration: underline;">タイトルへ戻る</a>
            </div>
        </form>
    </div>
</div>
@endsection
