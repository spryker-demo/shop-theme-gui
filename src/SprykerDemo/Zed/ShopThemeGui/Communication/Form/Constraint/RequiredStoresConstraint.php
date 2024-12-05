<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint;

use Symfony\Component\Validator\Constraint;

class RequiredStoresConstraint extends Constraint
{
    /**
     * @var string
     */
    protected const ERROR_MESSAGE_STORES_FIELD_REQUIRED = 'shop-themes.error.stores_field_is_required';

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return static::ERROR_MESSAGE_STORES_FIELD_REQUIRED;
    }
}
