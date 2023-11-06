<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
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
    protected function saveShopTheme(ShopThemeTransfer $shopThemeTransfer): ShopThemeResponseTransfer
    {
        return $this->getFactory()->getShopThemeFacade()->duplicateShopTheme($shopThemeTransfer);
    }

    /**
     * @param int $idShopTheme
     *
     * @return \Generated\Shared\Transfer\ShopThemeTransfer|null
     */
    protected function findShopThemeTransfer(int $idShopTheme): ?ShopThemeTransfer
    {
        $shopThemeTransfer = $this->getFactory()->getShopThemeFacade()->findShopTheme(
            (new ShopThemeCriteriaTransfer())
                ->setIdShopTheme($idShopTheme)
                ->setWithStoreRelations(true),
        );

        if ($shopThemeTransfer === null) {
            return null;
        }

        return $shopThemeTransfer->setIdShopTheme(null);
    }
}
