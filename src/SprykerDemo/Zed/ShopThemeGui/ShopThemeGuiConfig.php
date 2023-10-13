<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui;

use Spryker\Zed\Kernel\AbstractBundleConfig;

class ShopThemeGuiConfig extends AbstractBundleConfig
{
    /**
     * @var array<string>
     */
    public const LOGO_ALLOWED_MIME_TYPES = ['image/gif', 'image/png', 'image/jpeg', 'image/bmp', 'image/webp'];

    /**
     * @var string
     */
    public const LOGO_MAX_IMAGE_SIZE = '10M';

    /**
     * @var string
     */
    public const THEME_LIST_URL = '/shop-theme-gui';
}
