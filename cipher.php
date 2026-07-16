<?php
/* =========================================================
   HILL CIPHER — shared math functions (2x2 key matrix, mod 26)
   ========================================================= */

function textToNumbers(string $text): array {
    $numbers = [];
    for ($i = 0; $i < strlen($text); $i++) $numbers[] = ord($text[$i]) - ord('A');
    return $numbers;
}

function numbersToText(array $numbers): string {
    $text = '';
    foreach ($numbers as $num) {
        $mod = ((int)$num % 26 + 26) % 26;
        $text .= chr($mod + ord('A'));
    }
    return $text;
}

function modInverse(int $a, int $m): ?int {
    $a = (($a % $m) + $m) % $m;
    for ($x = 1; $x < $m; $x++) if ((($a * $x) % $m) === 1) return $x;
    return null;
}

function determinant2x2(array $m): int {
    return $m[0][0] * $m[1][1] - $m[0][1] * $m[1][0];
}

function matrixModInverse2x2(array $matrix, int $modulus): ?array {
    $det = determinant2x2($matrix);
    $detMod = (($det % $modulus) + $modulus) % $modulus;
    $detInv = modInverse($detMod, $modulus);
    if ($detInv === null) return null;

    $adjugate = [
        [ $matrix[1][1], -$matrix[0][1] ],
        [ -$matrix[1][0], $matrix[0][0] ],
    ];
    $inverse = [[0,0],[0,0]];
    for ($r = 0; $r < 2; $r++) {
        for ($c = 0; $c < 2; $c++) {
            $val = ($detInv * $adjugate[$r][$c]) % $modulus;
            if ($val < 0) $val += $modulus;
            $inverse[$r][$c] = $val;
        }
    }
    return $inverse;
}

function matrixVectorMultiplyMod(array $matrix, array $vector, int $modulus): array {
    $result = [];
    for ($r = 0; $r < 2; $r++) {
        $sum = $matrix[$r][0]*$vector[0] + $matrix[$r][1]*$vector[1];
        $mod = $sum % $modulus;
        if ($mod < 0) $mod += $modulus;
        $result[] = $mod;
    }
    return $result;
}

function prepareText(string $text): string {
    $text = strtoupper(preg_replace('/[^A-Za-z]/', '', $text));
    while (strlen($text) % 2 !== 0) $text .= 'X';
    return $text;
}

function hillEncrypt(string $plaintext, array $keyMatrix): string {
    $plaintext = prepareText($plaintext);
    $numbers = textToNumbers($plaintext);
    $out = '';
    for ($i = 0; $i < count($numbers); $i += 2) {
        $block = array_slice($numbers, $i, 2);
        $out .= numbersToText(matrixVectorMultiplyMod($keyMatrix, $block, 26));
    }
    return $out;
}

function hillDecrypt(string $ciphertext, array $keyMatrix): ?string {
    $inv = matrixModInverse2x2($keyMatrix, 26);
    if ($inv === null) return null;
    $numbers = textToNumbers(prepareText($ciphertext));
    $out = '';
    for ($i = 0; $i < count($numbers); $i += 2) {
        $block = array_slice($numbers, $i, 2);
        $out .= numbersToText(matrixVectorMultiplyMod($inv, $block, 26));
    }
    return $out;
}
