<?php

require_once INCLUDE_DIR.'class.format.php';

class RelativeTimeTest extends Test {
    var $name = 'Relative time formatting';

    function testExplicitReferenceDate() {
        $earlier = '2026-04-15 09:00:00 UTC';
        $later = '2026-04-15 09:15:00 UTC';
        $this->assertEqual(Format::relativeTime($earlier, $later),
            Format::relativeTime(strtotime($earlier), strtotime($later)));
        $this->assertEqual(Format::relativeTime(strtotime($later), $earlier),
            Format::relativeTime($later, strtotime($earlier)));
        $this->assertEqual(Format::relativeTime($earlier, (string) strtotime($later)),
            Format::relativeTime($earlier, strtotime($later)));
    }
}
return 'RelativeTimeTest';
?>
