--TEST--
Path coverage: restarted at a deeper level than before
--INI--
xdebug.mode=coverage
--FILE--
<?php
// Code coverage is restarted at a deeper level than there is storage for.
function restart(int $depth): string
{
    if ($depth > 0) {
        return restart($depth - 1);
    }
    xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE | XDEBUG_CC_BRANCH_CHECK);
    if ($depth === 0) {
        return "yes\n";
    }
    return "no\n";
}
xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE | XDEBUG_CC_BRANCH_CHECK);
require __DIR__ . '/coverage-path-stack.inc';
xdebug_stop_code_coverage(false);
echo restart(200);
xdebug_stop_code_coverage();
echo "done\n";
?>
--EXPECT--
yes
done
