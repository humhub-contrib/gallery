<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) 2026 HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 */

namespace humhub\modules\gallery\assets;

use humhub\components\assets\AssetBundle;

/**
 * The asset bundle for the sidebar snippet: only its thumbnail grid, without the gallery pages' styles
 */
class SnippetAssets extends AssetBundle
{
    /**
     * @inheritdoc
     */
    public $sourcePath = '@gallery/resources';

    public $css = [
        'css/snippet.css',
    ];
}
