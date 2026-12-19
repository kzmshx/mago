<?php

$resolver =
    static::$modelNameResolvers[static::class]
        ?? static::$modelNameResolvers[self::class]
        ?? static::$modelNameResolver;

function resolve(): string
{
    return (
        static::$modelNameResolvers[static::class]
            ?? static::$modelNameResolvers[self::class]
            ?? static::$defaultModelName
    );
}
