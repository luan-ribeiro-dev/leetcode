<?php
class Solution {

    private function isOpenBrackets(string $char): bool {
        return $char === "{" || $char === "[" || $char === "(";
    }

    private function isClosedBrackets(string $char): bool {
        return $char === "}" || $char === "]" || $char === ")";
    }

    private function isCompatible(string $open_bracket, string $close_bracket) {
        return $open_bracket === "{" && $close_bracket === "}"
            || $open_bracket === "[" && $close_bracket === "]"
            || $open_bracket === "(" && $close_bracket === ")";
    }

    /**
     * @param string $s
     * @return bool
     */
    public function isValid(string $s): bool {
        $open_brackets = [];
        for ($i = 0, $len = strlen($s); $i < $len; $i++) {
            $char = $s[$i];

            if (!count($open_brackets)) {
                if ($this->isClosedBrackets($char)) return false;
                $open_brackets[] = $char;
            } else if ($this->isOpenBrackets($char)) {
                $open_brackets[] = $char;
            } else if ($this->isClosedBrackets($char)) {
                $last_open_bracket = array_last($open_brackets);
                if ($this->isCompatible($last_open_bracket, $char)) {
                    array_pop($open_brackets);
                } else {
                    return false;
                }
            } else {
                return false;
            }
        }

        if (count($open_brackets)) return false;

        return true;
    }
}