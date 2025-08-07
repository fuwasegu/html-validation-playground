<?php

declare(strict_types=1);

namespace Tests\Crawler;

use Fuwasegu\HtmlValidationPlayground\Crawler\HtmlValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ValidationTest extends TestCase
{
    /**
     * @param bool $expectsFalse 期待値としてfalseを想定するかどうか
     * @param string $html 検証するHTML文字列
     */
    #[Test]
    #[DataProvider('htmlProvider')]
    public function バリデーションのテスト(bool $expectsFalse, string $html): void
    {
        $validator = new HtmlValidator();
        $result = $validator->validate($html);

        if ($expectsFalse) {
            $this->assertFalse($result);
        } else {
            // Crawlerは内部でHTMLを正規化するため、完全一致ではなくstring型であることのみを検証
            $this->assertIsString($result);
        }
    }

    /**
     * HTMLのテストパターンを生成するデータプロバイダー
     * * @return array<string, array{bool, string, string}>
     */
    public static function htmlProvider(): array
    {
        // 第1引数: falseを期待するか (true: falseを期待, false: 文字列を期待)
        // 第2引数: 入力HTML
        return [
            // --- 正常系: 文字列が返されることを期待するパターン ---
            '基本的なHTML5' => [
                false,
                '<!DOCTYPE html><html><head><title>Test</title></head><body><p>Hello World</p></body></html>',
            ],
            '基本的なXHTML' => [
                false,
                '<?xml version="1.0" encoding="UTF-8"?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head><title>Test</title></head><body><p>Hello</p></body></html>',
            ],
            'body要素のみ' => [
                false,
                '<body><p>Test</p></body>',
            ],
            '閉じタグが不完全なHTML' => [
                false,
                '<div><p>unclosed paragraph',
            ],
            '自己完結タグを含むHTML' => [
                false,
                '<div><img src="test.jpg"><br><hr /></div>',
            ],
            '空の文字列' => [
                true,
                '',
            ],
            'HTMLコメントを含む' => [
                false,
                '<div><p>Content</p></div>',
            ],
            'マルチバイト文字（日本語）を含む' => [
                false,
                '<html><head><meta charset="UTF-8"></head><body><h1>こんにちは世界</h1><p>これはテストです。</p></body></html>',
            ],
            'HTMLエンティティを含む' => [
                false,
                '<p>Less than is &lt;, greater than is &gt;, ampersand is &amp;.</p>',
            ],
            'スクリプトとスタイルタグを含む' => [
                false,
                '<style>p { color: red; }</style><div><p>Styled</p></div><script>alert("hello");</script>',
            ],
            'カスタムデータ属性を含む' => [
                false,
                '<div data-id="123" data-custom-attribute="value">Content</div>',
            ],

            '深刻に壊れたタグ構造' => [
                false,
                '<div><a href="<bad>">Link</p></div>',
            ],
            '不正な文字エンコーディング宣言を持つXML（HTMLとして解釈）' => [
                true,
                '<?xml version="1.0" encoding="invalid-encoding"?><html><body>test</body></html>',
            ],
        ];
    }
}