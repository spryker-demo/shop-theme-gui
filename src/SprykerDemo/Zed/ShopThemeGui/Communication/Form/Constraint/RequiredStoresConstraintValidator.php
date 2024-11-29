<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint;

use Generated\Shared\Transfer\StoreRelationTransfer;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class RequiredStoresConstraintValidator extends ConstraintValidator
{
    /**
     * @param mixed $value
     * @param \Symfony\Component\Validator\Constraint|\SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint\RequiredStoresConstraint $constraint
     *
     * @return void
     */
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof RequiredStoresConstraint) {
            return;
        }

        if ($value instanceof StoreRelationTransfer && count($value->getIdStores()) === 0) {
            $this->context->buildViolation($constraint->getMessage())
                ->atPath('id_stores')
                ->addViolation();
        }
    }
}
