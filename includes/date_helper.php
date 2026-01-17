<?php
function formatDateItalian($date, $format = 'full') {
    $giorni = [
        'Monday' => 'Lunedì',
        'Tuesday' => 'Martedì',
        'Wednesday' => 'Mercoledì',
        'Thursday' => 'Giovedì',
        'Friday' => 'Venerdì',
        'Saturday' => 'Sabato',
        'Sunday' => 'Domenica'
    ];
    
    $mesi = [
        'January' => 'Gennaio',
        'February' => 'Febbraio',
        'March' => 'Marzo',
        'April' => 'Aprile',
        'May' => 'Maggio',
        'June' => 'Giugno',
        'July' => 'Luglio',
        'August' => 'Agosto',
        'September' => 'Settembre',
        'October' => 'Ottobre',
        'November' => 'Novembre',
        'December' => 'Dicembre'
    ];
    
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    
    if ($timestamp === false) {
        return $date;
    }
    
    switch ($format) {
        case 'full':
            $result = date('l, d F Y', $timestamp);
            break;
        case 'long':
            $result = date('d F Y', $timestamp);
            break;
        case 'medium':
            $result = date('l, d/m/Y', $timestamp);
            break;
        case 'short':
            $result = date('d/m/Y', $timestamp);
            break;
        case 'day_only':
            $result = date('l', $timestamp);
            break;
        case 'day_short':
            $result = date('D', $timestamp);
            $giorniCorti = [
                'Mon' => 'Lun',
                'Tue' => 'Mar',
                'Wed' => 'Mer',
                'Thu' => 'Gio',
                'Fri' => 'Ven',
                'Sat' => 'Sab',
                'Sun' => 'Dom'
            ];
            return $giorniCorti[$result] ?? $result;
        case 'month_year':
            $result = date('F Y', $timestamp);
            break;
        default:
            $result = date($format, $timestamp);
    }
    
    foreach ($giorni as $en => $it) {
        $result = str_replace($en, $it, $result);
    }
    
    foreach ($mesi as $en => $it) {
        $result = str_replace($en, $it, $result);
    }
    
    return $result;
}

function getTodayItalian($format = 'full') {
    return formatDateItalian(date('Y-m-d'), $format);
}

function getItalianDayName($dayNumber) {
    $giorni = ['Domenica', 'Lunedì', 'Martedì', 'Mercoledì', 'Giovedì', 'Venerdì', 'Sabato'];
    return $giorni[$dayNumber] ?? '';
}
?>
