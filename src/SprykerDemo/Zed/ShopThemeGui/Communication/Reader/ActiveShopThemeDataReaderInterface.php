<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Reader;

use Generated\Shared\Transfer\ShopThemeDataTransfer;

interface ActiveShopThemeDataReaderInterface
{
    /**
     * @param int $idStore
     *
     * @return \Generated\Shared\Transfer\ShopThemeDataTransfer
     */
    public function getShopThemeDataByIdStore(int $idStore): ShopThemeDataTransfer;
}
