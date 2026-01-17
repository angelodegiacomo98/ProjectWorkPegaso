<?php
$nav_items = [
    'dashboard' => ['label' => 'Bacheca', 'href' => 'index.php', 'icon' => 'dashbord'],
    'doctors' => ['label' => 'Medici', 'href' => 'doctors.php', 'icon' => 'doctor'],
    'schedule' => ['label' => 'Programmazione', 'href' => 'schedule.php', 'icon' => 'schedule'],
    'appointment' => ['label' => 'Appuntamenti', 'href' => 'appointment.php', 'icon' => 'appoinment'],
    'patient' => ['label' => 'Pazienti', 'href' => 'patient.php', 'icon' => 'patient'],
    'invoices' => ['label' => 'Fatture', 'href' => 'invoices.php', 'icon' => 'invoice'],
    'admins' => ['label' => 'Amministratori', 'href' => 'admins.php', 'icon' => 'admin']
];

$current_page = $current_page ?? 'dashboard';
?>
<button class="nav-toggle" onclick="toggleNav()">
    <span></span>
    <span></span>
    <span></span>
</button>
<nav class="admin-nav" id="mainNav">
    <div class="nav-header">
        <div class="nav-profile">
            <img src="../img/user.png" alt="Admin" class="nav-avatar">
            <div class="nav-user-info">
                <span class="nav-username">Amministratore</span>
                <span class="nav-email">admin@mediprenota.it</span>
            </div>
        </div>
        <a href="../logout.php" class="logout-btn btn-primary-soft btn" style="width:100%;text-align:center;display:block;">Esci</a>
    </div>
    <ul class="nav-menu">
        <?php foreach ($nav_items as $key => $item): ?>
            <li class="nav-item <?php echo ($current_page === $key) ? 'active' : ''; ?>">
                <a href="<?php echo $item['href']; ?>" class="nav-link menu-icon-<?php echo $item['icon']; ?><?php echo ($current_page === $key) ? ' active' : ''; ?>">
                    <span><?php echo $item['label']; ?></span>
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
