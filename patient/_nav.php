<?php
$current_page = isset($current_page) ? $current_page : 'home';
$pages = [
    'home' => ['url' => 'index.php', 'icon' => 'home', 'text' => 'Home'],
    'doctors' => ['url' => 'doctors.php', 'icon' => 'doctor', 'text' => 'Tutti i Medici'],
    'schedule' => ['url' => 'schedule.php', 'icon' => 'session', 'text' => 'Sessioni Programmate'],
    'appointment' => ['url' => 'appointment.php', 'icon' => 'appoinment', 'text' => 'Le Mie Prenotazioni'],
    'invoices' => ['url' => 'invoices.php', 'icon' => 'invoice', 'text' => 'Le Mie Fatture'],
    'settings' => ['url' => 'settings.php', 'icon' => 'settings', 'text' => 'Impostazioni']
];
?>
<button class="nav-toggle" onclick="toggleNav()">
    <span></span>
    <span></span>
    <span></span>
</button>
<nav class="admin-nav" id="mainNav">
    <div class="nav-header">
        <div class="nav-profile">
            <img src="../img/user.png" alt="Utente" class="nav-avatar">
            <div class="nav-user-info">
                <span class="nav-username"><?php echo substr($username, 0, 15); ?></span>
                <span class="nav-email"><?php echo substr($useremail, 0, 25); ?></span>
            </div>
        </div>
        <a href="../logout.php" class="logout-btn btn-primary-soft btn" style="width:100%;text-align:center;display:block;">Esci</a>
    </div>
    <ul class="nav-menu">
        <?php foreach($pages as $key => $page): ?>
        <li class="nav-item">
            <a href="<?php echo $page['url']; ?>" class="nav-link menu-icon-<?php echo $page['icon']; ?><?php echo ($current_page === $key) ? ' active' : ''; ?>">
                <span><?php echo $page['text']; ?></span>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</nav>
<script>
function toggleNav() {
    document.getElementById('mainNav').classList.toggle('open');
}
document.addEventListener('click', function(e) {
    const nav = document.getElementById('mainNav');
    const toggle = document.querySelector('.nav-toggle');
    if (nav && !nav.contains(e.target) && !toggle.contains(e.target)) {
        nav.classList.remove('open');
    }
});
</script>
