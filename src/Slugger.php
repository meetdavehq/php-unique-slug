<?php

declare(strict_types=1);

namespace Meetdavehq\Slug;

/**
 * Framework-agnostic unique slug generator.
 *
 * Real-life source: SO threads on unique slugs for posts/products
 * @see https://stackoverflow.com/questions/37859974/laravel-how-to-properly-generate-unique-slugs-from-article-titles
 * @see https://stackoverflow.com/questions/48264084/how-to-get-unique-slug-to-same-post-title-for-other-time-too
 */
final class Slugger
{
    public function __construct(
        private readonly string $separator = '-',
        private readonly ?int $maxLength = 120
    ) {
    }

    public function slugify(string $text): string
    {
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($text, \Normalizer::FORM_D);
            if (is_string($normalized)) {
                $text = $normalized;
            }
        }
        $text = preg_replace('/\p{Mn}/u', '', $text) ?? $text;
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^a-z0-9]+/u', $this->separator, $text) ?? $text;
        $text = trim($text, $this->separator);
        if ($this->maxLength !== null && mb_strlen($text) > $this->maxLength) {
            $text = mb_substr($text, 0, $this->maxLength);
            $text = rtrim($text, $this->separator);
        }
        return $text !== '' ? $text : 'item';
    }

    /**
     * @param iterable<string> $existing Existing slugs (e.g. from DB)
     */
    public function unique(string $text, iterable $existing = []): string
    {
        $base = $this->slugify($text);
        $taken = [];
        foreach ($existing as $slug) {
            $taken[mb_strtolower((string) $slug)] = true;
        }
        if (!isset($taken[$base])) {
            return $base;
        }
        $i = 2;
        while ($i < 10000) {
            $candidate = $base . $this->separator . $i;
            if ($this->maxLength !== null && mb_strlen($candidate) > $this->maxLength) {
                $trim = $this->maxLength - mb_strlen($this->separator . (string) $i);
                $candidate = rtrim(mb_substr($base, 0, max(1, $trim)), $this->separator)
                    . $this->separator . $i;
            }
            if (!isset($taken[mb_strtolower($candidate)])) {
                return $candidate;
            }
            $i++;
        }
        throw new \RuntimeException('Unable to allocate unique slug');
    }

    /**
     * @param callable(string): bool $exists returns true if slug already used
     */
    public function uniqueWhere(string $text, callable $exists): string
    {
        $base = $this->slugify($text);
        if (!$exists($base)) {
            return $base;
        }
        $i = 2;
        while ($i < 10000) {
            $candidate = $base . $this->separator . $i;
            if (!$exists($candidate)) {
                return $candidate;
            }
            $i++;
        }
        throw new \RuntimeException('Unable to allocate unique slug');
    }
}
