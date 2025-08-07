<?php

declare(strict_types=1);

namespace Fuwasegu\HtmlValidationPlayground\Purifier;

use Fuwasegu\HtmlValidationPlayground\Validator;
use HTMLPurifier;
use HTMLPurifier_Config;

class HtmlValidator implements Validator
{
    private readonly HTMLPurifier $purifier;

    public function __construct(
        ?HTMLPurifier_Config $config = null
    ) {
        if ($config === null) {
            $config = HTMLPurifier_Config::createDefault();

            // パフォーマンス向上のため、キャッシュ用のディレクトリ指定は【必須】
            // Webサーバーが書き込める権限を持つディレクトリを指定してください。
            // 例: /path/to/your/project/cache/htmlpurifier
            $cachePath = sys_get_temp_dir() . '/htmlpurifier-cache';
            if (!is_dir($cachePath)) {
                mkdir($cachePath, 0755, true);
            }
            $config->set('Cache.SerializerPath', $cachePath);

            // 基本的な設定例
            $config->set('HTML.Doctype', 'HTML 4.01 Transitional');
            $config->set('Core.Encoding', 'UTF-8');
        }

        $this->purifier = new HTMLPurifier($config);
    }

    public function validate(string $html): string|false
    {
        // 元のHTMLから空白を除いたものが空なら、そのまま空文字列を返す
        if (trim($html) === '') {
            return '';
        }

        // HTML Purifier を使ってHTMLを無害化する
        $cleanHtml = $this->purifier->purify($html);

        // 元のHTMLにはコンテンツがあったのに、浄化後に完全に空になった場合
        // (例: <script>タグのみだった場合など) は、バリデーション失敗と見なし false を返す
        if (empty($cleanHtml)) {
            return false;
        }

        return $cleanHtml;
    }
}