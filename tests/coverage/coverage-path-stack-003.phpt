--TEST--
Path coverage: restarted at the level of a function with more branches
--INI--
xdebug.mode=coverage
--FILE--
<?php
// restart() has fewer opcodes than covered_large() and runs at the same level
// after it: it must not continue from the last branch of covered_large().
function restart(int $i): string
{
    xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE | XDEBUG_CC_BRANCH_CHECK);
    if ($i > 0) {
        return "yes\n";
    }
    return "no\n";
}
xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE | XDEBUG_CC_BRANCH_CHECK);
require __DIR__ . '/coverage-path-stack-large.inc';
covered_large(9);
xdebug_stop_code_coverage(false);
echo restart(1);
xdebug_stop_code_coverage();
echo "done\n";
?>
--EXPECT--
yes
done
