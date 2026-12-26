<?php

declare(strict_types=1);

namespace MiroFish\StanceFlows;

use InvalidArgumentException;

final class Flows
{
    /** Compare two maps of persistent agent IDs to stance labels. */
    public static function compare(array $before, array $after): array
    {
        foreach ([$before, $after] as $round) {
            foreach ($round as $id => $label) {
                if (trim((string) $id) === '' || !is_string($label) || trim($label) === '') {
                    throw new InvalidArgumentException('IDs and stance labels must be nonblank; labels must be strings.');
                }
            }
        }

        $arrivals = array_diff_key($after, $before);
        $departures = array_diff_key($before, $after);
        $matched = count($before) - count($departures);
        $changed = 0;
        $counts = $shares = $balance = [];
        foreach ([$before, $after] as $round) {
            foreach ($round as $label) {
                $balance[$label] = ['switches' => 0, 'membership' => 0];
            }
        }
        foreach ($arrivals as $label) {
            ++$balance[$label]['membership'];
        }
        foreach ($departures as $label) {
            --$balance[$label]['membership'];
        }
        foreach ($before as $id => $from) {
            if (!isset($after[$id])) {
                continue;
            }
            $to = $after[$id];
            $counts[$from][$to] = ($counts[$from][$to] ?? 0) + 1;
            if ($from !== $to) {
                ++$changed;
                --$balance[$from]['switches'];
                ++$balance[$to]['switches'];
            }
        }
        foreach ($counts as $from => $row) {
            $total = array_sum($row);
            foreach ($row as $to => $count) {
                $shares[$from][$to] = (float) $count / $total;
            }
        }
        $changeRate = $matched ? (float) $changed / $matched : null;
        return compact('matched', 'changed', 'changeRate', 'arrivals', 'departures', 'counts', 'shares', 'balance');
    }

    /** Yield each adjacent comparison without retaining the entire history. */
    public static function history(iterable $rounds): \Generator
    {
        $previous = null;
        $pairs = 0;
        foreach ($rounds as $round) {
            if (!is_array($round)) {
                throw new InvalidArgumentException('Each round must be an array.');
            }
            if ($previous !== null) {
                yield self::compare($previous, $round);
                ++$pairs;
            }
            $previous = $round;
        }
        if (!$pairs) {
            throw new InvalidArgumentException('Provide at least two rounds.');
        }
    }
}
