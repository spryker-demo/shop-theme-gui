<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Reader;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;

class StoreActiveShopThemeReader implements StoreActiveShopThemeReaderInterface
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
     * @var array<int, \Generated\Shared\Transfer\ShopThemeTransfer>
     */
    protected static array $shopThemeTransfersIndexedByIdStore;

    /**
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     */
    public function __construct(ShopThemeFacadeInterface $shopThemeFacade)
    {
        $this->shopThemeFacade = $shopThemeFacade;
        static::$shopThemeTransfersIndexedByIdStore = [];
    }

    /**
     * @param int $idStore
     *
     * @return \Generated\Shared\Transfer\ShopThemeTransfer|null
     */
    public function findShopThemeByIdStore(int $idStore): ?ShopThemeTransfer
    {
        if (isset(static::$shopThemeTransfersIndexedByIdStore[$idStore])) {
            return static::$shopThemeTransfersIndexedByIdStore[$idStore];
        }

        $shopThemeCriteriaTransfer = $this->createShopThemeCriteriaTransfer($idStore);
        $shopThemeTransfers = $this->shopThemeFacade->getShopThemes($shopThemeCriteriaTransfer);

        if (!$shopThemeTransfers) {
            return null;
        }

        return static::$shopThemeTransfersIndexedByIdStore[$idStore] = reset($shopThemeTransfers);
    }

    /**
     * @param int $idStore
     *
     * @return \Generated\Shared\Transfer\ShopThemeCriteriaTransfer
     */
    protected function createShopThemeCriteriaTransfer(int $idStore): ShopThemeCriteriaTransfer
    {
        return (new ShopThemeCriteriaTransfer())
            ->setStoreIds([$idStore])
            ->setWithStoreRelations(true)
            ->setStatus(static::STATUS_ACTIVE);
    }
}
