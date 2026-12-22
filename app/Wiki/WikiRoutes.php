<?php

final class WikiRoutes
{
    private static function url(string $clean, array $query = []): string
    {
        $path = $clean;
        return $query ? $path.'?'.http_build_query($query) : $path;
    }

    public static function index(): string
    {
        return self::url('/wiki');
    }

    public static function view(string $id): string
    {
        return self::url('/wiki/video', ['id' => $id]);
    }

    public static function stream(string $id): string
    {
        return self::url('/wiki/video/stream', ['id' => $id]);
    }
}
