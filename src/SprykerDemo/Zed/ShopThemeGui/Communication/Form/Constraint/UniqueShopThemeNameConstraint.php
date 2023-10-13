<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint;

use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;
use Symfony\Component\Validator\Constraint;

class UniqueShopThemeNameConstraint extends Constraint
{
    /**
     * @var \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    protected ShopThemeFacadeInterface $shopThemeFacade;

    /**
     * @var string
     */
    protected const ERROR_MESSAGE_NAME_IS_NOT_UNIQUE = 'shop-themes.error.name_is_not_unique';

    /**
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     */
    public function __construct(ShopThemeFacadeInterface $shopThemeFacade)
    {
        parent::__construct();
        $this->shopThemeFacade = $shopThemeFacade;
    }

    /**
     * @return \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    public function getShopThemeFacade(): ShopThemeFacadeInterface
    {
        return $this->shopThemeFacade;
    }

    /**
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     *
     * @return void
     */
    public function setShopThemeFacade(ShopThemeFacadeInterface $shopThemeFacade): void
    {
        $this->shopThemeFacade = $shopThemeFacade;
    }

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return static::ERROR_MESSAGE_NAME_IS_NOT_UNIQUE;
    }
}
