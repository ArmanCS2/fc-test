<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper\HtmlHelper as CakeHtmlHelper;

/**
 * Cake2 views use Html->css/script(..., ['inline' => false]) to queue assets in layout blocks.
 */
class HtmlHelper extends CakeHtmlHelper
{
    public function css(array|string $path, array $options = []): ?string
    {
        if (array_key_exists('inline', $options) && $options['inline'] === false) {
            $options['block'] = 'css';
            unset($options['inline']);
        }

        return parent::css($path, $options);
    }

    public function script(array|string $url, array $options = []): ?string
    {
        if (array_key_exists('inline', $options) && $options['inline'] === false) {
            $options['block'] = $options['block'] ?? 'script';
            unset($options['inline']);
        }

        return parent::script($url, $options);
    }
}
