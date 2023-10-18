<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint;

use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;
use Symfony\Component\Validator\Constraint;

class ValidStoreRelationConstraint extends Constraint
{
    /**
     * @var string
     */
    protected const ERROR_MESSAGE_STORE_ALREADY_USED_IN_ACTIVE_THEME = 'shop-themes.error.store_already_used_in_active_theme';

    /**
     * @var \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    protected ShopThemeFacadeInterface $shopThemeFacade;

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
        return static::ERROR_MESSAGE_STORE_ALREADY_USED_IN_ACTIVE_THEME;
    }
}
