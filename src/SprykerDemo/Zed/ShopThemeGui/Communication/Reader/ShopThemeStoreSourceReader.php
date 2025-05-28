<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Reader;

use Generated\Shared\Transfer\StoreTransfer;
use SprykerDemo\Zed\ShopThemeGui\Dependency\Plugin\ShopThemeStoreSourcePluginInterface;

class ShopThemeStoreSourceReader implements ShopThemeStoreSourceReaderInterface
{
    /**
     * @var \SprykerDemo\Zed\ShopThemeGui\Dependency\Plugin\ShopThemeStoreSourcePluginInterface
     */
    protected ShopThemeStoreSourcePluginInterface $shopThemeStoreSourcePlugin;

    /**
     * @param \SprykerDemo\Zed\ShopThemeGui\Dependency\Plugin\ShopThemeStoreSourcePluginInterface $shopThemeStoreSourcePlugin
     */
    public function __construct(ShopThemeStoreSourcePluginInterface $shopThemeStoreSourcePlugin)
    {
        $this->shopThemeStoreSourcePlugin = $shopThemeStoreSourcePlugin;
    }

    /**
     * @return \Generated\Shared\Transfer\StoreTransfer|null
     */
    public function findStore(): ?StoreTransfer
    {
        return $this->shopThemeStoreSourcePlugin->findStore();
    }
}
