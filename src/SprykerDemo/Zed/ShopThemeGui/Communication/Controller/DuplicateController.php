<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Generated\Shared\Transfer\ShopThemeResponseTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;

class DuplicateController extends BaseSaveController
{
    /**
     * @var string
     */
    protected const SHOP_THEME_SAVED_SUCCESS_MESSAGE = 'Theme successfully duplicated.';

    /**
     * @param \Generated\Shared\Transfer\ShopThemeTransfer $shopThemeTransfer
     *
     * @return \Generated\Shared\Transfer\ShopThemeResponseTransfer
     */
    protected function executeSubmission(ShopThemeTransfer $shopThemeTransfer): ShopThemeResponseTransfer
    {
        $shopThemeTransfer->setIdShopTheme(null);

        return parent::executeSubmission($shopThemeTransfer);
    }
}
