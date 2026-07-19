<?php

$currentPage = $_GET['page'] ?? 'dashboard';

function active($page, $currentPage){
    return $page == $currentPage ? 'active' : '';
}

?>

<aside class="sidebar">

    <div class="logo">

        <h2>LifeSync</h2>

        <span>Synchronize Your Life</span>

    </div>

    <nav>

        <ul>

            <li class="<?= active('dashboard',$currentPage); ?>">
                <a href="index.php?page=dashboard">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="<?= active('finance',$currentPage); ?>">
                <a href="index.php?page=finance">
                    <i class="fa-solid fa-wallet"></i>
                    <span>Finance</span>
                </a>
            </li>

            <li class="<?= active('journal',$currentPage); ?>">
                <a href="index.php?page=journal">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Journal</span>
                </a>
            </li>

            <li class="<?= active('goals',$currentPage); ?>">
                <a href="index.php?page=goals">
                    <i class="fa-solid fa-bullseye"></i>
                    <span>Goals</span>
                </a>
            </li>

            <li class="<?= active('learning',$currentPage); ?>">
                <a href="index.php?page=learning">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>Learning</span>
                </a>
            </li>

            <li class="<?= active('schedule',$currentPage); ?>">
                <a href="index.php?page=schedule">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Schedule</span>
                </a>
            </li>

            <li class="<?= active('profile',$currentPage); ?>">
                <a href="index.php?page=profile">
                    <i class="fa-solid fa-user"></i>
                    <span>Profile</span>
                </a>
            </li>

            <li class="<?= active('settings',$currentPage); ?>">
                <a href="index.php?page=settings">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

            <li>
                <a href="auth/logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </li>

        </ul>

    </nav>

</aside>