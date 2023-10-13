<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class UniqueShopThemeNameConstraintValidator extends ConstraintValidator
{
    /**
     * @param mixed $value
     * @param \Symfony\Component\Validator\Constraint $constraint
     *
     * @return void
     */
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof UniqueShopThemeNameConstraint) {
            return;
        }

        $rootForm = $this->context->getRoot();

        /** @var \SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint\ShopThemeTransfer $shopThemeTransfer */
        $shopThemeTransfer = $rootForm->getData();
        $shopThemeId = $shopThemeTransfer->getIdShopTheme();

        $shopThemeCriteriaTransfer = (new ShopThemeCriteriaTransfer())->setShopThemeName($value);

        if ($shopThemeTransfer->getIdShopTheme()) {
            $shopThemeCriteriaTransfer->setExcludedShopThemeIds([$shopThemeId]);
        }

        $isShopNameNotUnique = $constraint->getShopThemeFacade()
            ->shopThemeExists($shopThemeCriteriaTransfer);

        if ($isShopNameNotUnique) {
            $this->context->buildViolation($constraint->getMessage())
                ->addViolation();
        }
    }
}
