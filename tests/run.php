<?php
use MiroFish\StanceFlows\Flows;
require $argv[1] ?? __DIR__.'/../src/Flows.php';
$n = 0;
function check(bool $ok): void {
    global $n;
    if (!$ok) throw new Exception("Check failed at $n");
    ++$n;
}
$rounds = [];
foreach ([null,'yes','no'] as $x) foreach ([null,'yes','no'] as $y) {
    $rounds[] = array_filter(['A'=>$x,'B'=>$y]);
}
foreach ($rounds as $a) foreach ($rounds as $b) {
    $r = Flows::compare($a, $b);
    check($r['matched'] + count($r['arrivals']) === count($b));
    check($r['matched'] + count($r['departures']) === count($a));
    check(($r['changeRate'] === null) === ($r['matched'] === 0));
    foreach ($r['balance'] as $s=>$entry) {
        check(array_sum($entry) === (array_count_values($b)[$s] ?? 0) - (array_count_values($a)[$s] ?? 0));
    }
    foreach ($r['shares'] as $row) check(array_sum($row) == 1);
}
$a = ['A'=>'yes','B'=>'no','C'=>'yes'];
$b = ['A'=>'no','B'=>'yes','D'=>'yes'];
check(Flows::compare($a,$b)['counts']['yes']['no'] === 1);
check(Flows::compare($a,$b)['changeRate'] === 1.0);
check(array_column(iterator_to_array(Flows::history([$a,$b,$b])), 'changed') === [2,0]);
foreach ([[[]], [[],[' '=>'x']], [[],[1=>null]], [[],[1=>' ']]] as $bad) {
    try { iterator_to_array(Flows::history($bad)); check(false); }
    catch (InvalidArgumentException $e) { check(true); }
}
echo "$n checks passed\n";
