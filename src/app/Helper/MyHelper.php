<?php

namespace App\Helper;

class MyHelper
{
    public static function cosineSimilarity($a, $b)
    {
        // 🚨 Safety checks
        if (empty($a) || empty($b) || !is_array($a) || !is_array($b)) {
            return 0;
        }

        $dot = 0;
        $normA = 0;
        $normB = 0;

        $length = min(count($a), count($b));

        if ($length === 0) {
            return 0;
        }

        for ($i = 0; $i < $length; $i++) {
            $dot += $a[$i] * $b[$i];
            $normA += $a[$i] * $a[$i];
            $normB += $b[$i] * $b[$i];
        }

        if ($normA == 0 || $normB == 0) {
            return 0;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }
}
