<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/Slugger.php';

use Meetdavehq\Slug\Slugger;

function assert_true(bool $c, string $m): void
{
    if (!$c) {
        fwrite(STDERR, "FAIL: $m\n");
        exit(1);
    }
    echo "PASS: $m\n";
}

$s = new Slugger();
assert_true($s->slugify('Hello World!') === 'hello-world', 'basic slugify');
assert_true($s->unique('Hello', ['hello']) === 'hello-2', 'unique -2');
assert_true($s->unique('Hello', ['hello', 'hello-2']) === 'hello-3', 'unique -3');

$slug = $s->uniqueWhere('News', fn (string $c) => in_array($c, ['news', 'news-2'], true));
assert_true($slug === 'news-3', 'uniqueWhere');

echo "\nAll tests passed.\n";
