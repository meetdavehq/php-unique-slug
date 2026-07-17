# meetdavehq/php-unique-slug

[![License: MIT](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-%3E%3D8.1-777BB4?logo=php&logoColor=white)](#)
[![Packagist](https://img.shields.io/badge/packagist-meetdavehq%2Fphp--unique--slug-orange)](#-installation)
[![Portfolio](https://img.shields.io/badge/portfolio-meetdave.space-purple)](https://meetdave.space)
[![GitHub](https://img.shields.io/badge/GitHub-meetdavehq-181717?logo=github)](https://github.com/meetdavehq)

> **PHP package:** turn titles into URL slugs and make them unique (`post`, `post-2`, `post-3`) — works with plain PHP, Laravel, or any CMS.

---

## Source of the problem (real life)

Every blog/CMS reimplements unique slugs when two posts share a title.

**Sources:**

- [SO — Laravel: How to properly generate unique slugs from article titles?](https://stackoverflow.com/questions/37859974/laravel-how-to-properly-generate-unique-slugs-from-article-titles)
- [SO — How to get unique slug to same post-title for other time too?](https://stackoverflow.com/questions/48264084/how-to-get-unique-slug-to-same-post-title-for-other-time-too)
- [SO — creating a unique slug from name, check database existing slug](https://stackoverflow.com/questions/62262095/creating-a-unique-slug-from-name-check-database-existing-slug)

## Installation

### Composer

```bash
composer require meetdavehq/php-unique-slug
```

From GitHub (before Packagist):

```bash
composer config repositories.meetdavehq/php-unique-slug vcs https://github.com/meetdavehq/php-unique-slug
composer require meetdavehq/php-unique-slug:dev-main
```

Or `composer.json`:

```json
{
  "repositories": [
    { "type": "vcs", "url": "https://github.com/meetdavehq/php-unique-slug" }
  ],
  "require": {
    "meetdavehq/php-unique-slug": "dev-main"
  }
}
```

**Requirements:** PHP ≥ 8.1, `ext-mbstring` (optional `ext-intl` for better Unicode).

## Usage

```php
use Meetdavehq\Slug\Slugger;

$slugger = new Slugger();

echo $slugger->slugify('Hello World!'); // hello-world

// From an array of existing DB slugs:
echo $slugger->unique('Hello World!', ['hello-world']); // hello-world-2

// With a DB callback (Laravel example):
$slug = $slugger->uniqueWhere($title, function (string $candidate) {
    return \App\Models\Post::where('slug', $candidate)->exists();
});
```

### Laravel sketch

```php
// app/Models/Post.php
use Meetdavehq\Slug\Slugger;

protected static function booted(): void
{
    static::creating(function (Post $post) {
        $slugger = new Slugger();
        $post->slug = $slugger->uniqueWhere(
            $post->title,
            fn (string $s) => static::where('slug', $s)->exists()
        );
    });
}
```

## API

| Method | Description |
|---|---|
| `slugify(string $text): string` | Base slug |
| `unique(string $text, iterable $existing): string` | Append `-2`, `-3`, … |
| `uniqueWhere(string $text, callable $exists): string` | DB-friendly |

## Author

Built by **Dave** ([@meetdavehq](https://github.com/meetdavehq)).

- Portfolio: [meetdave.space](https://meetdave.space)
- GitHub: [github.com/meetdavehq](https://github.com/meetdavehq)
- Email: olumefundavid@gmail.com

## License

MIT

---

**Build100 · PHP package** · v1.0.0  
[meetdave.space](https://meetdave.space) · [@meetdavehq](https://github.com/meetdavehq)
