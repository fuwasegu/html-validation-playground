<?php

declare(strict_types=1);

namespace Fuwasegu\HtmlValidationPlayground\Crawler;

use Fuwasegu\HtmlValidationPlayground\Validator;
use Symfony\Component\DomCrawler\Crawler;

class HtmlValidator implements Validator
{
    public function validate(string $html): string|false
    {
        try {
            $crawler = new Crawler($html);

            return $crawler->html();
        } catch (\Throwable $e) {
            return false;
        }
    }
}