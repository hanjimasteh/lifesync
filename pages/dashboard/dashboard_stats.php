<?php

/* ==========================================
   PRODUCTIVITY SCORE
========================================== */

$score = 0;

/* ---------- Goals ---------- */

if(($goals['total'] ?? 0) > 0){

    $score += (($goals['selesai'] / $goals['total']) * 20);

}

/* ---------- Learning ---------- */

if(($learning['total'] ?? 0) > 0){

    $score += (($learning['selesai'] / $learning['total']) * 20);

}

/* ---------- Journal ---------- */

if(($journal['total'] ?? 0) >= 10){

    $score += 20;

}else{

    $score += (($journal['total'] ?? 0) * 2);

}

/* ---------- Schedule ---------- */

if(($schedule['total'] ?? 0) >= 10){

    $score += 20;

}else{

    $score += (($schedule['total'] ?? 0) * 2);

}

/* ---------- Finance ---------- */

if(($finance['income'] ?? 0) > 0){

    $score += 20;

}

/* ---------- Maksimal 100 ---------- */

if($score > 100){

    $score = 100;

}

$score = round($score);

/* ==========================================
   STATUS
========================================== */

if($score >= 90){

    $productivity = "Excellent 🔥";

}elseif($score >= 75){

    $productivity = "Very Good 🚀";

}elseif($score >= 60){

    $productivity = "Good 👍";

}elseif($score >= 40){

    $productivity = "Keep Going 💪";

}else{

    $productivity = "Let's Start 🌱";

}