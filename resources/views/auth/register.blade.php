@extends('layouts.garden')

@section('title', 'はじめてのとうろく - コトノハ・ガーデン')

@section('content')
<div id="scene-register" class="scene active" style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
    <div class="welcome-content" style="background: rgba(255, 255, 255, 0.9); padding: 20px; border-radius: 10px; width: 90%; max-width: 350px;">
        <h2 style="font-weight: bold; font-size: 1.2rem; color: #333; margin-bottom: 20px; text-align: center;">はじめてのとうろく</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div style="margin-bottom: 15px;">
                <label for="name" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">おなまえ（保護者）</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->get('name')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <!-- Email Address -->
            <div style="margin-bottom: 15px;">
                <label for="email" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">メールアドレス</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <!-- Password -->
            <div style="margin-bottom: 15px;">
                <label for="password" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">パスワード</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->get('password')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <!-- Confirm Password -->
            <div style="margin-bottom: 20px;">
                <label for="password_confirmation" style="display: block; font-size: 0.9rem; color: #555; margin-bottom: 5px;">パスワード（かくにん用）</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" style="color: red; font-size: 0.8rem;" />
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn-puni-small" style="width: 100%; border: none; background: #2563eb;">とうろくする</button>
            </div>
            
            <div style="text-align: center; margin-top: 15px;">
                <a href="{{ route('login') }}" style="font-size: 0.85rem; color: #666; text-decoration: underline;">すでにアカウントをお持ちの方</a>
            </div>
            
            <div style="text-align: center; margin-top: 10px;">
                <a href="{{ route('home') }}" style="font-size: 0.85rem; color: #666; text-decoration: underline;">タイトルへ戻る</a>
            </div>
        </form>
    </div>
</div>
@endsection
