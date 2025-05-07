<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Reader;

use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Generated\Shared\Transfer\UserConditionsTransfer;
use Generated\Shared\Transfer\UserCriteriaTransfer;
use Generated\Shared\Transfer\UserTransfer;
use Spryker\Zed\User\Business\UserFacadeInterface;

class UserStoreShopThemeDataReader implements UserStoreShopThemeDataReaderInterface
{
    /**
     * @var \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeReaderInterface
     */
    protected ActiveShopThemeReaderInterface $activeShopThemeReader;

    /**
     * @var \Spryker\Zed\User\Business\UserFacadeInterface
     */
    protected UserFacadeInterface $userFacade;

    /**
     * @param \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeReaderInterface $activeShopThemeReader
     * @param \Spryker\Zed\User\Business\UserFacadeInterface $userFacade
     */
    public function __construct(
        ActiveShopThemeReaderInterface $activeShopThemeReader,
        UserFacadeInterface $userFacade
    ) {
        $this->activeShopThemeReader = $activeShopThemeReader;
        $this->userFacade = $userFacade;
    }

    /**
     * @return \Generated\Shared\Transfer\ShopThemeDataTransfer
     */
    public function getShopThemeData(): ShopThemeDataTransfer
    {
        if (!$this->userFacade->hasCurrentUser()) {
            return new ShopThemeDataTransfer();
        }

        $idUser = $this->userFacade->getCurrentUser()->getIdUserOrFail();
        $userTransfer = $this->findUserTransferById($idUser);

        if (!$userTransfer || !$userTransfer->getFkStore()) {
            return new ShopThemeDataTransfer();
        }

        return $this->findShopThemeDataByIdStore($userTransfer->getFkStore()) ?? new ShopThemeDataTransfer();
    }

    /**
     * @param int $idStore
     *
     * @return \Generated\Shared\Transfer\ShopThemeDataTransfer|null
     */
    protected function findShopThemeDataByIdStore(int $idStore): ?ShopThemeDataTransfer
    {
        $shopThemeTransfers = $this->activeShopThemeReader->getShopThemes();

        foreach ($shopThemeTransfers as $shopThemeTransfer) {
            $storeTransfers = $shopThemeTransfer->getStoreRelationOrFail()->getStores();

            foreach ($storeTransfers as $storeTransfer) {
                if ($storeTransfer->getIdStore() === $idStore) {
                    return $shopThemeTransfer->getShopThemeData();
                }
            }
        }

        return null;
    }

    /**
     * @param int $idUser
     *
     * @return \Generated\Shared\Transfer\UserTransfer|null
     */
    protected function findUserTransferById(int $idUser): ?UserTransfer
    {
        $userConditionsTransfer = (new UserConditionsTransfer())
            ->setUserIds([$idUser]);
        $userCriteriaTransfer = (new UserCriteriaTransfer())
            ->setUserConditions($userConditionsTransfer);

        $userCollectionTransfer = $this->userFacade->getUserCollection($userCriteriaTransfer);

        if ($userCollectionTransfer->getUsers()->count() === 0) {
            return null;
        }

        return $userCollectionTransfer->getUsers()->getIterator()->current();
    }
}
