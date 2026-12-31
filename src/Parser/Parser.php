<?php

declare(strict_types=1);

namespace Spiral\JsonSchemaGenerator\Parser;

/**
 * @internal
 */
final class Parser implements ParserInterface
{
    /**
     * @param class-string|\ReflectionClass<object> $class
     */
    #[\Override]
    public function parse(\ReflectionClass|string $class): ClassParserInterface
    {
        return new ClassParser($class);
    }
}
