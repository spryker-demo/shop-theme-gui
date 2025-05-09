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
     * @var \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\StoreActiveShopThemeReaderInterface
     */
    protected StoreActiveShopThemeReaderInterface $storeActiveShopThemeReader;

    /**
     * @var \Spryker\Zed\User\Business\UserFacadeInterface
     */
    protected UserFacadeInterface $userFacade;

    /**
     * @param \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\StoreActiveShopThemeReaderInterface $storeActiveShopThemeReader
     * @param \Spryker\Zed\User\Business\UserFacadeInterface $userFacade
     */
    public function __construct(
        StoreActiveShopThemeReaderInterface $storeActiveShopThemeReader,
        UserFacadeInterface $userFacade
    ) {
        $this->storeActiveShopThemeReader = $storeActiveShopThemeReader;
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

        $shopThemeTransfer = $this->storeActiveShopThemeReader->findShopThemeByIdStore($userTransfer->getFkStore());

        return $shopThemeTransfer ? $shopThemeTransfer->getShopThemeDataOrFail() : new ShopThemeDataTransfer();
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
