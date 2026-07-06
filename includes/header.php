<div class="topbar">
    <div class="topbar-left">
        <button class="menu-btn">☰</button>
    </div>

    <div class="profile-card">
        <div class="profile-info">
            <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong>
            <small><?= htmlspecialchars($_SESSION['role']); ?></small>
        </div>
    </div>
</div>