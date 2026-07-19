<?php

require_once "config/koneksi.php";

$user_id = (int)$_SESSION['id'];

$q = mysqli_query($conn,"
SELECT *
FROM settings
WHERE user_id='$user_id'
LIMIT 1
");

$setting = mysqli_fetch_assoc($q);

if(!$setting){

    mysqli_query($conn,"
    INSERT INTO settings(user_id,theme,notifications)
    VALUES('$user_id','dark',1)
    ");

    $setting = [
        "theme"=>"dark",
        "notifications"=>1
    ];
}

?>

<section class="settings-page fade-up">

<div class="settings-header">

<div>

<h1>
<i class="fa-solid fa-gear"></i>
Settings
</h1>

<p>
Kelola preferensi akun LifeSync milikmu.
</p>

</div>

</div>
<div class="setting-card">

<h3>

<i class="fa-solid fa-palette"></i>

Appearance

</h3>

<form id="settingForm">

<label class="switch-row">

<span>Dark Mode</span>

<label class="switch">

<input
type="checkbox"
name="theme"
value="dark"
<?= $setting['theme']=="dark" ? "checked" : ""; ?>>

<span class="slider"></span>

</label>

</label>

<span class="slider"></span>

</label>

</label>

<i class="fa-solid fa-bell"></i>

Notification

</h3>

<label class="switch-row">

<span>Aktifkan Reminder</span>

<input
type="checkbox"
<?= $setting['notifications'] ? "checked" : ""; ?>>

</label>

</div>

<div class="setting-card">

<h3>

<i class="fa-solid fa-user-shield"></i>

Account

</h3>

<a
href="pages/profile/edit_profile.php"
class="setting-link">

Edit Profil

</a>

<a
href="pages/profile/change_password.php"
class="setting-link">

Ganti Password

</a>

</div>

<div class="setting-card">

<h3>

<i class="fa-solid fa-database"></i>

Data

</h3>

<button
class="setting-btn">

Export Data

</button>

</div>

</div>

</section>