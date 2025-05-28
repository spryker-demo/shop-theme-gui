<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Dependency\Plugin;

use Generated\Shared\Transfer\StoreTransfer;

interface ShopThemeStoreSourcePluginInterface
{
    /**
     * Specification:
     * - Finds the store transfer object.
     *
     * @api
     *
     * @return \Generated\Shared\Transfer\StoreTransfer|null
     */
    public function findStore(): ?StoreTransfer;
}
