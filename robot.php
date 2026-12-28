<?php
declare(strict_types=1);

// Номера направлений растут по часовой стрелке от севера.
const STEPS = [[-1,0], [0,1], [1,0], [0,-1]];

function turnRobot(int $direction, int $quarterTurns): int {
    return ($direction + ($quarterTurns % 4) + 4) % 4;
}

function canStep(array $map, int $row, int $col): bool {
    return $row >= 0 && $row < count($map)
        && $col >= 0 && $col < strlen($map[$row])
        && $map[$row][$col] !== '#';
}

function atGoal(array $position, array $goal): bool {
    return $position === $goal;
}

function endpoints(array $map): array {
    if (!$map || !is_string($map[0]) || $map[0] === '') {
        throw new InvalidArgumentException('Пустая карта');
    }
    $width = strlen($map[0]);
    $points = ['S'=>[], 'G'=>[]];
    foreach ($map as $r => $line) {
        if (!is_string($line) || strlen($line) !== $width) {
            throw new InvalidArgumentException('Разная длина строк');
        }
        for ($c = 0; $c < $width; ++$c) {
            $tile = $line[$c];
            if (isset($points[$tile])) {
                $points[$tile][] = [$r, $c];
            } elseif ($tile !== '#' && $tile !== '.') {
                throw new InvalidArgumentException("Неизвестный символ ($r,$c)");
            }
        }
    }
    foreach ($points as $symbol => $positions) {
        if (count($positions) !== 1) {
            throw new InvalidArgumentException("Нужна ровно одна метка $symbol");
        }
    }
    return [$points['S'][0], $points['G'][0]];
}

function walkRobot(array $map): array {
    $map = array_values($map);
    [$position, $goal] = endpoints($map);
    $direction = 1;
    $path = [$position];
    $seen = [];
    $checks = 0;
    while (true) {
        if (atGoal($position, $goal)) {
            $status = 'found';
            break;
        }
        [$r, $c] = $position;
        if (isset($seen[$r][$c][$direction])) {
            $status = 'cycle';
            break;
        }
        $seen[$r][$c][$direction] = true;
        foreach ([1, 0, -1, 2] as $turn) {
            $candidate = turnRobot($direction, $turn);
            [$dr, $dc] = STEPS[$candidate];
            ++$checks;
            if (canStep($map, $r + $dr, $c + $dc)) {
                $direction = $candidate;
                $position = [$r + $dr, $c + $dc];
                $path[] = $position;
                continue 2; // Вернуться к проверке цели во внешнем цикле.
            }
        }
        $status = 'trapped';
        break;
    }
    return ['status'=>$status, 'moves'=>count($path)-1, 'checks'=>$checks, 'path'=>$path];
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    try {
        $map = ['#######', '#S...G#', '#######'];
        if (isset($argv[1])) {
            if (!is_file($argv[1]) || !is_readable($argv[1])) {
                throw new InvalidArgumentException('Карта недоступна');
            }
            $map = file($argv[1], FILE_IGNORE_NEW_LINES);
            if ($map === false) throw new InvalidArgumentException('Ошибка чтения');
        }
        echo json_encode(walkRobot($map), JSON_THROW_ON_ERROR), PHP_EOL;
    } catch (InvalidArgumentException $e) {
        fwrite(STDERR, 'Ошибка входа: '.$e->getMessage().PHP_EOL);
        exit(1);
    }
}
