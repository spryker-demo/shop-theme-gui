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
     * @var \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeDataReaderInterface
     */
    protected ActiveShopThemeDataReaderInterface $activeShopThemeDataReader;

    /**
     * @var \Spryker\Zed\User\Business\UserFacadeInterface
     */
    protected UserFacadeInterface $userFacade;

    /**
     * @param \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeDataReaderInterface $activeShopThemeDataReader
     * @param \Spryker\Zed\User\Business\UserFacadeInterface $userFacade
     */
    public function __construct(
        ActiveShopThemeDataReaderInterface $activeShopThemeDataReader,
        UserFacadeInterface $userFacade
    ) {
        $this->activeShopThemeDataReader = $activeShopThemeDataReader;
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

        return $this->activeShopThemeDataReader->getShopThemeDataByIdStore($userTransfer->getFkStore());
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
