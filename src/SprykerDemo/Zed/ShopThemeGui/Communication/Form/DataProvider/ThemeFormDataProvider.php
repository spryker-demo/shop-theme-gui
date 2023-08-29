<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form\DataProvider;

use Generated\Shared\Transfer\ShopThemeTransfer;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig;

class ThemeFormDataProvider
{
    /**
     * @var \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    protected ShopThemeFacadeInterface $shopThemeFacade;

    /**
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     */
    public function __construct(ShopThemeFacadeInterface $shopThemeFacade)
    {
        $this->shopThemeFacade = $shopThemeFacade;
    }

    /**
     * @param int $idShopTheme
     *
     * @return array<string, string>
     */
    public function getData(int $idShopTheme): array
    {
        $shopThemeTransfer = $this->shopThemeFacade->findShopThemeById($idShopTheme) ?? (new ShopThemeTransfer())->setData([]);

        return array_merge(
            $shopThemeTransfer->toArray(),
            $shopThemeTransfer->getData(),
            [
                'storeRelation' => $shopThemeTransfer->getStoreRelation(),
                'logoUrl' => $shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_LOGO_FILE] ?? null,
                'backofficeLogoUrl' => $shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE] ?? null,
                'mpLogoUrl' => $shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_MP_LOGO_FILE] ?? null,
            ],
        );
    }
}
