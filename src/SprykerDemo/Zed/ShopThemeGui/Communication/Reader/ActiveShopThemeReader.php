<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Reader;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;

class ActiveShopThemeReader implements ActiveShopThemeReaderInterface
{
    /**
     * @uses \Orm\Zed\ShopTheme\Persistence\Map\SpyShopThemeTableMap::COL_STATUS_ACTIVE
     *
     * @var string
     */
    protected const STATUS_ACTIVE = 'active';

    /**
     * @var \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    protected ShopThemeFacadeInterface $shopThemeFacade;

    /**
     * @var array<\Generated\Shared\Transfer\ShopThemeTransfer|null>
     */
    protected static array $shopThemeTransfers;

    /**
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     */
    public function __construct(ShopThemeFacadeInterface $shopThemeFacade)
    {
        $this->shopThemeFacade = $shopThemeFacade;
        static::$shopThemeTransfers = [];
    }

    /**
     * @return array<\Generated\Shared\Transfer\ShopThemeTransfer>
     */
    public function getShopThemes(): array
    {
        if (!static::$shopThemeTransfers) {
            $this->initShopThemeTransfers();
        }

        return static::$shopThemeTransfers;
    }

    /**
     * @return void
     */
    protected function initShopThemeTransfers(): void
    {
        $shopThemeCriteriaTransfer = (new ShopThemeCriteriaTransfer())
            ->setWithStoreRelations(true)
            ->setStatus(static::STATUS_ACTIVE);

        static::$shopThemeTransfers = $this->shopThemeFacade->getShopThemes($shopThemeCriteriaTransfer);
    }
}
