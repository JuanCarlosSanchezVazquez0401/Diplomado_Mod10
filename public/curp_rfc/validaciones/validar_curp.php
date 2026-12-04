<?php

function CurpValido(string $curp): bool {
    $curpLimpio = strtoupper(trim($curp));

    $regexCURP = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM](AS|BC|BS|CC|CS|CH|CL|CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/';
    // - Los slashes / ... / delimitan el patrón; la "i" al final ignora mayúsculas/minúsculas.
    // - ^ significa "inicio del texto" y $ significa "fin del texto" (evita texto extra antes o después).
    // - [A-Z][AEIOUX][A-Z]{2} -> 4 letras iniciales (la 2ª es vocal interna).
    // - \d{2} -> 2 dígitos del año de nacimiento.
    // - (0[1-9]|1[0-2]) -> mes válido de 01 a 12.
    // - (0[1-9]|[12]\d|3[01]) -> día válido de 01 a 31.
    // - [HM] -> sexo (Hombre o Mujer).
    // - (AS|...|NE) -> clave de entidad federativa.
    // - [B-DF-HJ-NP-TV-Z]{3} -> 3 consonantes internas.
    // - [A-Z\d]\d -> homoclave/dígito verificador al final.

    return preg_match($regexCURP, $curpLimpio) === 1;
    // preg_match busca si $curpLimpio cumple con $regexCURP.
}