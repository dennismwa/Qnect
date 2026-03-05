<?php

declare(strict_types=1);

namespace App;

/**
 * Match score: compare creator vs receiver answers and return percentage + message.
 */
class MatchScore
{
    public static function calculate(array $creatorAnswers, array $receiverAnswers): array
    {
        $compared = 0;
        $matched = 0;
        foreach ($creatorAnswers as $qid => $creatorVal) {
            if (!isset($receiverAnswers[$qid])) {
                continue;
            }
            $compared++;
            if (self::valuesMatch($creatorVal, $receiverAnswers[$qid])) {
                $matched++;
            }
        }
        $percent = $compared > 0 ? (int) round(($matched / $compared) * 100) : 0;
        return [
            'percent' => $percent,
            'matched' => $matched,
            'total' => $compared,
            'message' => self::messageFor($percent),
        ];
    }

    private static function valuesMatch(mixed $a, mixed $b): bool
    {
        if (is_string($a) && is_string($b)) {
            $decodedA = json_decode($a, true);
            $decodedB = json_decode($b, true);
            if (is_array($decodedA) && is_array($decodedB)) {
                sort($decodedA);
                sort($decodedB);
                return $decodedA === $decodedB;
            }
            return strtolower(trim($a)) === strtolower(trim($b));
        }
        $a = is_string($a) ? strtolower(trim($a)) : $a;
        $b = is_string($b) ? strtolower(trim($b)) : $b;
        if ($a === $b) {
            return true;
        }
        if (is_numeric($a) && is_numeric($b)) {
            return (float) $a === (float) $b;
        }
        return false;
    }

    private static function messageFor(int $percent): string
    {
        if ($percent >= 90) {
            return 'Soulmate Energy';
        }
        if ($percent >= 70) {
            return 'Strong Vibes';
        }
        if ($percent >= 40) {
            return 'Interesting Match';
        }
        return 'Opposites Attract';
    }
}
