--TEST--
Path coverage: restarted without cleanup at the level of a function that has ended
--INI--
xdebug.mode=coverage
--FILE--
<?php
// covered() leaves its path behind at the level at which restart() then runs.
function restart(int $i): string
{
    xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE | XDEBUG_CC_BRANCH_CHECK);
    if ($i > 0) {
        return "yes\n";
    }
    return "no\n";
}
xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE | XDEBUG_CC_BRANCH_CHECK);
require __DIR__ . '/coverage-path-stack.inc';
covered(1);
xdebug_stop_code_coverage(false);
echo restart(1);
xdebug_stop_code_coverage();
echo "done\n";
?>
--EXPECT--
yes
done
