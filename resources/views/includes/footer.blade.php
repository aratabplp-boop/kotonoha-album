<footer class="garden-footer">
    <nav class="footer-nav">
        <a href="{{ route('garden') }}" class="nav-btn">
            <span class="nav-icon">🏠</span>
            <span class="nav-text">ホーム</span>
        </a>
        <a href="{{ route('album.index') }}" class="nav-btn">
            <span class="nav-icon">📚</span>
            <span class="nav-text">アルバム</span>
        </a>
        <a href="{{ route('unei') }}" class="nav-btn">
            <span class="nav-icon">📢</span>
            <span class="nav-text">お知らせ</span>
        </a>
        <a href="{{ route('tips') }}" class="nav-btn">
            <span class="nav-icon">🏆</span>
            <span class="nav-text">達人Tips</span>
        </a>
        <a href="{{ route('speakers.index') }}" class="nav-btn">
            <span class="nav-icon">💡</span>
            <span class="nav-text">かぞく</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="nav-btn">
            <span class="nav-icon">⚙️</span>
            <span class="nav-text">設定</span>
        </a>
    </nav>
</footer>
