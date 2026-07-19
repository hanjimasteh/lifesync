<?php

/* ==========================================
   ANALYTICS CHART
========================================== */

$chartLabels = [
    "Finance",
    "Goals",
    "Learning",
    "Journal",
    "Schedule"
];

$chartData = [

    (float)$score > 0 ? 20 : 0,

    ($goals['selesai'] ?? 0),

    ($learning['selesai'] ?? 0),

    ($journal['total'] ?? 0),

    ($schedule['total'] ?? 0)

];