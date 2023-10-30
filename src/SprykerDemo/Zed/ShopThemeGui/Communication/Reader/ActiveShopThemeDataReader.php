<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Reader;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use Spryker\Zed\Store\Business\StoreFacadeInterface;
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
     * @var \Spryker\Zed\Store\Business\StoreFacadeInterface
     */
    protected StoreFacadeInterface $storeFacade;

    /**
     * @var \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    protected ShopThemeFacadeInterface $shopThemeFacade;

    /**
     * @var array<\Generated\Shared\Transfer\ShopThemeTransfer|null>
     */
    protected static array $shopThemeTransfers;

    /**
     * @param \Spryker\Zed\Store\Business\StoreFacadeInterface $storeFacade
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     */
    public function __construct(StoreFacadeInterface $storeFacade, ShopThemeFacadeInterface $shopThemeFacade)
    {
        $this->storeFacade = $storeFacade;
        $this->shopThemeFacade = $shopThemeFacade;
        static::$shopThemeTransfers = [];
    }

    /**
     * @return \Generated\Shared\Transfer\ShopThemeDataTransfer
     */
    public function getShopThemeData(): ShopThemeDataTransfer
    {
        $activeShopThemeTransfer = $this->findActiveShopTheme();

        return $activeShopThemeTransfer && $activeShopThemeTransfer->getShopThemeData() ? $activeShopThemeTransfer->getShopThemeData() : new ShopThemeDataTransfer();
    }

    /**
     * @return \Generated\Shared\Transfer\ShopThemeTransfer|null
     */
    protected function findActiveShopTheme(): ?ShopThemeTransfer
    {
        $storeTransfer = $this->storeFacade->getCurrentStore(true);

        if ($storeTransfer->getName() === null) {
            return null;
        }

        if (!static::$shopThemeTransfers || !array_key_exists($storeTransfer->getName(), static::$shopThemeTransfers)) {
            static::$shopThemeTransfers[$storeTransfer->getName()] = $this->shopThemeFacade->findShopTheme(
                (new ShopThemeCriteriaTransfer())
                    ->setStoreName($storeTransfer->getName())
                    ->setStatus(static::STATUS_ACTIVE),
            );
        }

        return static::$shopThemeTransfers[$storeTransfer->getName()];
    }
}
