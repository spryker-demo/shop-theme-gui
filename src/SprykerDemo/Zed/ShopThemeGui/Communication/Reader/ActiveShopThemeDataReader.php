<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Reader;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;

class ActiveShopThemeDataReader implements ActiveShopThemeDataReaderInterface
{
    /**
     * @uses \Orm\Zed\ShopTheme\Persistence\Map\SpyShopThemeTableMap::COL_STATUS_ACTIVE
     *
     * @var string
     */
    protected const STATUS_ACTIVE = 'active';

    /**
     * @var \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ShopThemeStoreSourceReaderInterface
     */
    protected ShopThemeStoreSourceReaderInterface $shopThemeStoreSourceReader;

    /**
     * @var \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    protected ShopThemeFacadeInterface $shopThemeFacade;

    /**
     * @var array<int, \Generated\Shared\Transfer\ShopThemeTransfer|null>
     */
    protected static array $shopThemeTransfers;

    /**
     * @param \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ShopThemeStoreSourceReaderInterface $shopThemeStoreSourceReader
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     */
    public function __construct(
        ShopThemeStoreSourceReaderInterface $shopThemeStoreSourceReader,
        ShopThemeFacadeInterface $shopThemeFacade
    ) {
        $this->shopThemeStoreSourceReader = $shopThemeStoreSourceReader;
        $this->shopThemeFacade = $shopThemeFacade;

        static::$shopThemeTransfers = [];
    }

    /**
     * @return \Generated\Shared\Transfer\ShopThemeDataTransfer
     */
    public function getShopThemeData(): ShopThemeDataTransfer
    {
        $storeTransfer = $this->shopThemeStoreSourceReader->findStore();
        if (!$storeTransfer || !$storeTransfer->getIdStore()) {
            return new ShopThemeDataTransfer();
        }

        $activeShopThemeTransfer = $this->findActiveShopThemeByIdStore($storeTransfer->getIdStore());

        return $activeShopThemeTransfer && $activeShopThemeTransfer->getShopThemeData() ? $activeShopThemeTransfer->getShopThemeData() : new ShopThemeDataTransfer();
    }

    /**
     * @param int $idStore
     *
     * @return \Generated\Shared\Transfer\ShopThemeTransfer|null
     */
    protected function findActiveShopThemeByIdStore(int $idStore): ?ShopThemeTransfer
    {
        if (!static::$shopThemeTransfers || !array_key_exists($idStore, static::$shopThemeTransfers)) {
            static::$shopThemeTransfers[$idStore] = $this->shopThemeFacade->findShopTheme(
                (new ShopThemeCriteriaTransfer())
                    ->setStoreIds([$idStore])
                    ->setStatus(static::STATUS_ACTIVE),
            );
        }

        return static::$shopThemeTransfers[$idStore];
    }
}
