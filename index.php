<?php

$grid = [
    str_split("########"),
    str_split("#......#"),
    str_split("#.###..#"),
    str_split("#...#.##"),
    str_split("#X#....#"),
    str_split("########"),
];

$rows = count($grid);
$cols = count($grid[0]);

// Cari posisi awal player (X)
$playerRow = 0;
$playerCol = 0;

for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        if ($grid[$r][$c] === 'X') {
            $playerRow = $r;
            $playerCol = $c;
            break 2;
        }
    }
}

$itemRow = 4;
$itemCol = 5;

echo "Input langkah\n";

echo "Up (A): ";
$a = (int) trim(fgets(STDIN));

echo "Right (B): ";
$b = (int) trim(fgets(STDIN));

echo "Down (C): ";
$c = (int) trim(fgets(STDIN));

$currentRow = $playerRow;
$currentCol = $playerCol;

function move(array $grid, int &$row, int &$col, int $dr, int $dc, int $steps): bool
{
    $rows = count($grid);
    $cols = count($grid[0]);

    for ($i = 0; $i < $steps; $i++) {

        $nextRow = $row + $dr;
        $nextCol = $col + $dc;

        if (
            $nextRow < 0 ||
            $nextRow >= $rows ||
            $nextCol < 0 ||
            $nextCol >= $cols
        ) {
            return false;
        }

        if ($grid[$nextRow][$nextCol] === '#') {
            return false;
        }

        $row = $nextRow;
        $col = $nextCol;
    }

    return true;
}

$valid =
    move($grid, $currentRow, $currentCol, -1, 0, $a) &&
    move($grid, $currentRow, $currentCol, 0, 1, $b) &&
    move($grid, $currentRow, $currentCol, 1, 0, $c);

// Hapus posisi awal player
$grid[$playerRow][$playerCol] = '.';

// Tampilkan posisi akhir player kalo masih valid (kalo user nabrak pagar, posisinya di set di posisi awal)
if ($valid) {
    $grid[$currentRow][$currentCol] = 'X';
} else {
    // kalo gagal, player tetap di posisi awal
    $grid[$playerRow][$playerCol] = 'X';
}

echo PHP_EOL;

if ($valid && $currentRow === $itemRow && $currentCol === $itemCol) {
    echo "You Win! Item ditemukan.\n";
} else {
    echo "You Lose!\n";
    $grid[$itemRow][$itemCol] = '$'; // Tampilkan lokasi item yang dicari user
}

echo PHP_EOL;

foreach ($grid as $line) {
    echo implode('', $line) . PHP_EOL;
}
