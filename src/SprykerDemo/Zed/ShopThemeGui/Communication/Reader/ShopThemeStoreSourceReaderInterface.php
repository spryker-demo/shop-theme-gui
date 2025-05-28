<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Reader;

use Generated\Shared\Transfer\StoreTransfer;

interface ShopThemeStoreSourceReaderInterface
{
    /**
     * @return \Generated\Shared\Transfer\StoreTransfer|null
     */
    public function findStore(): ?StoreTransfer;
}
