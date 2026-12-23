<?php
function covered(int $x): int
{
    if ($x > 0) {
        return $x;
    }

    return -$x;
}
