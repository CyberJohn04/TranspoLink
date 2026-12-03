<?php

function icon(string $name): string
{
    $path = match($name) {
        'overview' => 'M3 10 12 3l9 7v10H3Z M9 20v-7h6v7','trips','fleet' => 'M5 17V6q0-3 3-3h8q3 0 3 3v11H5Z M5 9h14 M8 17v4 M16 17v4 M8 13h.01 M16 13h.01','bookings' => 'M6 3h12v18H6Z M9 7h6 M9 11h6 M9 15h4','tracking' => 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z M15 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0','advisories' => 'M3 9v6h5l11 5V4L8 9Z M8 15l2 6 M22 8v8','reports' => 'M4 20V10 M10 20V4 M16 20v-7 M22 20V7','settings' => 'M9 2h6v3l2 1 2.6-1.5 3 5.2L20 11v2l2.6 1.3-3 5.2L17 18l-2 1v3H9v-3l-2-1-2.6 1.5-3-5.2L4 13v-2L1.4 9.7l3-5.2L7 6l2-1Z M15.5 12a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0','more' => 'M4 6h16 M4 12h16 M4 18h16','profile','drivers' => 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0 M3 21v-2a9 9 0 0 1 18 0v2Z',default => 'M4 12h16 M14 6l6 6-6 6'
    };
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.$path.'"/></svg>';
}
