<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Tabs;

use Generated\Shared\Transfer\TabItemTransfer;
use Generated\Shared\Transfer\TabsViewTransfer;
use Spryker\Zed\Gui\Communication\Tabs\AbstractTabs;

class ShopThemeFormTabs extends AbstractTabs
{
    /**
     * @var string
     */
    protected const NAME_LOGO = 'logo';

    /**
     * @var string
     */
    protected const TITLE_LOGO = 'Logos';

    /**
     * @var string
     */
    protected const NAME_YVES = 'yves';

    /**
     * @var string
     */
    protected const TITLE_YVES = 'Storefront Colors';

    /**
     * @var string
     */
    protected const NAME_BACKOFFICE = 'backoffice';

    /**
     * @var string
     */
    protected const TITLE_BACKOFFICE = 'Back Office Colors';

    /**
     * @var string
     */
    protected const NAME_MERCHANT_PORTAL = 'mp';

    /**
     * @var string
     */
    protected const TITLE_MERCHANT_PORTAL = 'Merchant Portal Colors';

    /**
     * @var string
     */
    protected const NAME_STOREFRONT_CSS = 'css';

    /**
     * @var string
     */
    protected const TITLE_STOREFRONT_CSS = 'Storefront CSS';

    /**
     * @param \Generated\Shared\Transfer\TabsViewTransfer $tabsViewTransfer
     *
     * @return \Generated\Shared\Transfer\TabsViewTransfer
     */
    protected function build(TabsViewTransfer $tabsViewTransfer): TabsViewTransfer
    {
        return $tabsViewTransfer
            ->addTab((new TabItemTransfer())
                ->setName(static::NAME_LOGO)
                ->setTitle(static::TITLE_LOGO)
                ->setTemplate('@ShopThemeGui/Partials/shop-theme-logo-tab.twig'))
            ->addTab((new TabItemTransfer())
                ->setName(static::NAME_YVES)
                ->setTitle(static::TITLE_YVES)
                ->setTemplate('@ShopThemeGui/Partials/shop-theme-yves-tab.twig'))
            ->addTab((new TabItemTransfer())
                ->setName(static::NAME_BACKOFFICE)
                ->setTitle(static::TITLE_BACKOFFICE)
                ->setTemplate('@ShopThemeGui/Partials/shop-theme-backoffice-tab.twig'))
            ->addTab((new TabItemTransfer())
                ->setName(static::NAME_MERCHANT_PORTAL)
                ->setTitle(static::TITLE_MERCHANT_PORTAL)
                ->setTemplate('@ShopThemeGui/Partials/shop-theme-mp-tab.twig'))
            ->addTab((new TabItemTransfer())
                ->setName(static::NAME_STOREFRONT_CSS)
                ->setTitle(static::TITLE_STOREFRONT_CSS)
                ->setTemplate('@ShopThemeGui/Partials/shop-theme-yves-css-tab.twig'));
    }
}
