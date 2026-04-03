<?php

class GratikaInterviewTest
{
    // soal nomor 1
    public function sortArrayCustom(array $arr): array
    {
        $chars = [];
        $nums = [];

        foreach ($arr as $item) {
            if (is_numeric($item)) {
                $nums[] = $item;
            } else {
                $chars[] = $item;
            }
        }

        sort($chars); // urut abjad
        sort($nums);  // urut angka

        return array_merge($chars, $nums);
    }


    // soal nomor 2
    public function patternCount(string $text, string $pattern): int
    {
        $textLen = strlen($text);
        $patternLen = strlen($pattern);

        if ($patternLen == 0 || $patternLen > $textLen) {
            return 0;
        }

        $count = 0;

        for ($i = 0; $i <= $textLen - $patternLen; $i++) {
            $match = true;

            for ($j = 0; $j < $patternLen; $j++) {
                if ($text[$i + $j] !== $pattern[$j]) {
                    $match = false;
                    break;
                }
            }

            if ($match) {
                $count++;
            }
        }

        return $count;
    }


    // soal nomor 3
    public function countCharacters(string $input): array
    {
        $result = [];

        for ($i = 0; $i < strlen($input); $i++) {
            $char = $input[$i];

            if ($char === ' ')
                continue;

            if (!isset($result[$char])) {
                $result[$char] = 0;
            }

            $result[$char]++;
        }

        ksort($result);

        return $result;
    }
}

$test = new GratikaInterviewTest();

// A
echo "=== A ===\n";
$arr = [12, 9, 30, "A", "M", 99, 82, "J", "N", "B"];
print_r($test->sortArrayCustom($arr));

// B
echo "\n=== B ===\n";
echo $test->patternCount("palindrom", "ind") . "\n"; // 1
echo $test->patternCount("ababab", "aba") . "\n";   // 2
echo $test->patternCount("aaaaaa", "aa") . "\n";    // 5

// C
echo "\n=== C ===\n";
print_r($test->countCharacters("Hello World"));
print_r($test->countCharacters("Bismillah"));
print_r($test->countCharacters("MasyaAllah"));