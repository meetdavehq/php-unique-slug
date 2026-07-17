<?php

require_once dirname(__DIR__) . '/src/Slugger.php';

use Meetdavehq\Slug\Slugger;

$slugger = new Slugger();

echo $slugger->slugify('My First Blog Post!'), PHP_EOL;
echo $slugger->unique('My First Blog Post!', ['my-first-blog-post']), PHP_EOL;

// With DB-style callback
$exists = static fn (string $slug): bool => $slug === 'product';
echo $slugger->uniqueWhere('Product', $exists), PHP_EOL;
