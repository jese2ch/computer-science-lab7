<?php
declare(strict_types=1);
require __DIR__.'/robot.php';
require __DIR__.'/maze.php';

set_error_handler(function ($severity, $message) {
    throw new ErrorException($message, 0, $severity);
});
function verify(bool $ok, string $test): void {
    if (!$ok) throw new RuntimeException($test);
}

$cases = array_combine(['A','B','C','D','E'], array_values(examples()));
$cases['V2'] = file(__DIR__.'/variant-2.txt', FILE_IGNORE_NEW_LINES);
$cases['Fork'] = ['#######','#S...G#','#.#####','#.#####','#######'];
// Прогноз: статус робота, его успешная длина, кратчайшая длина.
$expected = [
    'A'=>['found',4,4], 'B'=>['found',8,8], 'C'=>['trapped',null,null],
    'D'=>['cycle',null,4], 'E'=>['found',2,2], 'V2'=>['cycle',null,4],
    'Fork'=>['found',8,4]
];
foreach ($cases as $name => $map) {
    $maze = parseMaze($map);
    [$status,$length,$shortest] = $expected[$name];
    $robot = walkRobot($map);
    $bfs = bfs($maze);
    verify($robot['status'] === $status && ($length === null || $robot['moves'] === $length), $name);
    verify($bfs['status'] === ($shortest === null ? 'no_path' : 'found') && $bfs['moves'] === $shortest, $name);
    $sample = rightHand($maze);
    foreach ($robot as $key => $value) verify($value === $sample[$key], "$name $key");
    foreach (['robot'=>$robot,'BFS'=>$bfs] as $label=>$result) {
        $path = $result['path'];
        if ($path) {
            verify($path[0] === $maze['start'] && count($path)-1 === $result['moves'], $name);
            verify((end($path) === $maze['goal']) === ($result['status'] === 'found'), $name);
            foreach ($path as $i=>[$r,$c]) {
                verify(isset($maze['grid'][$r][$c]) && $maze['grid'][$r][$c] !== '#', "$name cell");
                if ($i) verify(abs($path[$i-1][0]-$r)+abs($path[$i-1][1]-$c) === 1, "$name step");
            }
        } else verify($result['status'] === 'no_path', $name);
        printf("%s %s %s moves=%s checks=%d\n", $name,$label,$result['status'],$result['moves'] ?? '-', $result['checks']);
        if ($name === 'V2' || $name === 'B') echo json_encode($path), PHP_EOL;
    }
}
foreach ([[],['S.','G'],['S.'],['SSG'],['S?G']] as $i=>$bad) {
    try {
        walkRobot($bad);
        throw new RuntimeException("F$i accepted");
    } catch (InvalidArgumentException $e) {
        echo 'F'.($i+1).' Ошибка входа: '.$e->getMessage().PHP_EOL;
    }
}
verify(turnRobot(0,-5) === 3 && !canStep(['S.G'],0,-1) && !canStep(['S.G'],0,3),'bounds');
echo "OK", PHP_EOL;
