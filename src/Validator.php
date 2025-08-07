<?php

declare(strict_types=1);

namespace Fuwasegu\HtmlValidationPlayground;

interface Validator
{
    public function validate(string $html): string|false;
}