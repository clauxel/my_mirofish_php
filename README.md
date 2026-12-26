# MiroFish Stance Flows

Measure how individual agents change position between rounds of a [MiroFish](https://mirofish.work/) simulation. Works offline with PHP 8.1 or later in the PHP 8 series. Supply your own labeled snapshots.

```sh
composer require clauxel/mirofish-stance-flows
```

## When support stays flat

```php
<?php
require 'vendor/autoload.php';
use MiroFish\StanceFlows\Flows;

$a = ['A' => 'yes', 'B' => 'no', 'C' => 'yes'];
$b = ['A' => 'no', 'B' => 'yes', 'D' => 'yes'];
$result = Flows::compare($a, $b);
echo $result['counts']['yes']['no']; // 1
echo $result['changeRate'];          // 1 (both returning agents switched)

foreach (Flows::history([$a, $b, $b]) as $step) {
    echo $step['changed']; // 2, then 0
}
```

Support is two out of three in both rounds. C left and D joined. The two returning agents traded positions.

Use stable PHP array keys as IDs and nonblank, case-sensitive strings as labels. PHP treats integer keys and their canonical decimal strings as the same ID. Each snapshot needs one entry per ID.

- `matched` counts returning agents. `changeRate` is the fraction who switched, or null when nobody returned.
- `arrivals` and `departures` map IDs to their observed labels.
- `counts` and `shares` use origin then destination. Shares are conditional on returning agents with that origin. Absent pairs are omitted.
- For each label, add `switches` and `membership` in `balance` to recover its net count change.
- `history` accepts an ordered iterable of at least two snapshots and yields adjacent comparisons as it reads them.

MIT License.
