<?php

declare(strict_types=1);

namespace Spiral\JsonSchemaGenerator\Parser;

interface ParserInterface
{
    /**
     * @param class-string|\ReflectionClass<object> $class
     */
    public function parse(\ReflectionClass|string $class): ClassParserInterface;
}
