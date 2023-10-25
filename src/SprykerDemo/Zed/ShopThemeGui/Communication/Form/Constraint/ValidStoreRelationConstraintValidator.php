<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
use Generated\Shared\Transfer\StoreRelationTransfer;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class ValidStoreRelationConstraintValidator extends ConstraintValidator
{
    /**
     * @uses \Orm\Zed\ShopTheme\Persistence\Map\SpyShopThemeTableMap::COL_STATUS_ACTIVE
     *
     * @var string
     */
    protected const STATUS_ACTIVE = 'active';

    /**
     * @param mixed $value
     * @param \Symfony\Component\Validator\Constraint $constraint
     *
     * @return void
     */
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ValidStoreRelationConstraint) {
            return;
        }

        $rootForm = $this->context->getRoot();

        /** @var \Generated\Shared\Transfer\ShopThemeTransfer $shopThemeTransfer */
        $shopThemeTransfer = $rootForm->getData();
        $shopThemeId = $shopThemeTransfer->getIdShopTheme();

        if (!$shopThemeId || !$value instanceof StoreRelationTransfer) {
            return;
        }

        if ($shopThemeTransfer->getStatus() !== static::STATUS_ACTIVE) {
            return;
        }

        $isActiveShopThemeExists = $constraint->getShopThemeFacade()->shopThemeExists(
            (new ShopThemeCriteriaTransfer())->setStatus(static::STATUS_ACTIVE)
                ->setExcludedShopThemeIds([$shopThemeId])
                ->setStoreIds($value->getIdStores()),
        );

        if (!$isActiveShopThemeExists) {
            return;
        }

        $this->context->buildViolation($constraint->getMessage())
            ->atPath('id_stores')
            ->addViolation();
    }
}
