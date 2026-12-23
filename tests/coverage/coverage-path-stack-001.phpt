--TEST--
Path coverage: function is still running when code coverage is restarted
--INI--
xdebug.mode=coverage
--FILE--
<?php
// The function that starts and stops coverage is itself still running.
function run(): void
{
    for ($i = 0; $i < 2; $i++) {
        xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE | XDEBUG_CC_BRANCH_CHECK);
        require_once __DIR__ . '/coverage-path-stack.inc';
        if ($i > 0) {
            echo "second\n";
        } else {
            echo "first\n";
        }
        covered($i);
        xdebug_stop_code_coverage();
    }
}
run();
echo "done\n";
?>
--EXPECT--
first
second
done
