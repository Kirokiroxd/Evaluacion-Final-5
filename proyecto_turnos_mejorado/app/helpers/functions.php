<?php
function isWeekend(string $yyyy_mm_dd): bool {
    $ts = strtotime($yyyy_mm_dd);
    if ($ts === false) return false;
    $w = (int)date('N', $ts); // 6=sabado, 7=domingo
    return $w >= 6;
}

/**
 * Valida si una fecha-hora es agendable según el rol del profesional.
 * @return array [bool ok, string|null error]
 */
function isAllowedSlotByRole(string $rol, string $fecha, string $hora): array {
    $ts = strtotime($fecha);
    if ($ts === false) return [false, 'Fecha inválida'];
    $dow = (int)date('N', $ts); // 1=lun .. 7=dom
    $hhmm = substr($hora, 0, 5); // HH:MM

    // Normaliza a HH:MM (corta segundos si vinieran)
    if (!preg_match('/^\d{2}:\d{2}$/', $hhmm)) {
        return [false, 'Hora inválida'];
    }

    // Bloqueo de almuerzo (exactamente 12:00)
    if ($hhmm === '12:00') {
        return [false, '12:00 es hora de almuerzo'];
    }

    if ($rol === 'profesor') {
    // Clases: solo Vie(5), Sáb(6), Dom(7)
    if ($dow < 5) return [false, 'Clases: solo Viernes, Sábado o Domingo'];

    // Bloquea completamente la hora de almuerzo 12:00–12:59
    if ($hhmm >= '12:00' && $hhmm < '13:00') {
        return [false, '12:00–12:59 es hora de almuerzo'];
    }

    // Rango permitido 10:00–15:00 (INCLUYE las 15:00).
    // Si NO quieres permitir iniciar a las 15:00, cambia "> '15:00'" por ">= '15:00'".
    if ($hhmm < '10:00' || $hhmm > '15:00') {
        return [false, 'Clases: horario 10:00 a 15:00'];
    }

    return [true, null];
}


    if ($rol === 'psicologo') {
        // Psicología: Lun(1) a Jue(4)
        if ($dow > 4) return [false, 'Psicología: solo de Lunes a Jueves'];
        // Rango 10:00–17:00 (inicio permitido a las 17:00; si 17:00 debe ser fin, cambia <= por <)
        if ($hhmm < '10:00' || $hhmm > '17:00') {
            return [false, 'Psicología: horario 10:00 a 17:00'];
        }
        return [true, null];
    }

    // Otros roles: sin restricciones extras (o añade más reglas aquí)
    return [true, null];
}
