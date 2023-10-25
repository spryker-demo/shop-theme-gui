<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use Generated\Shared\Transfer\TabItemTransfer;
use Generated\Shared\Transfer\TabsViewTransfer;
use Spryker\Zed\Kernel\Communication\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 */
class CreateController extends AbstractController
{
    /**
     * @var string
     */
    protected const SHOP_THEME_CREATE_ERROR_MESSAGE = 'Shop theme was not created successfully.';

    /**
     * @var string
     */
    protected const SHOP_THEME_CREATE_SUCCESS_MESSAGE = 'Theme successfully created';

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|array<string, mixed>
     */
    public function indexAction(Request $request)
    {
        $form = $this
            ->getFactory()
            ->getThemeForm((new ShopThemeTransfer())->setShopThemeData(new ShopThemeDataTransfer()))
            ->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $shopThemeResponseTransfer = $this->getFactory()->getShopThemeFacade()->saveShopTheme($form->getData());
            if ($shopThemeResponseTransfer->getIsSuccess()) {
                $this->addSuccessMessage(static::SHOP_THEME_CREATE_SUCCESS_MESSAGE);

                return $this->redirectResponse(RoutingConstants::THEME_LIST_URL);
            }

            $this->addErrorMessage($shopThemeResponseTransfer->getErrorMessage() ?? static::SHOP_THEME_CREATE_ERROR_MESSAGE);
        }

        $tabsViewTransfer = (new TabsViewTransfer())
            ->setIsNavigable(false)
            ->setActiveTabName('Yves')
            ->addTab((new TabItemTransfer())
                ->setName('Yves')
                ->setTitle('Yves')
                ->setTemplate('@ShopThemeGui/Partials/shop-theme-yves-tab.twig')
            )
            ->addTab((new TabItemTransfer())
                ->setName('Backoffice')
                ->setTitle('Backoffice')
                ->setTemplate('@ShopThemeGui/Partials/shop-theme-backoffice-tab.twig')
            )
            ->addTab((new TabItemTransfer())
                ->setName('mp')
                ->setTitle('Merchant Portal')
                ->setTemplate('@ShopThemeGui/Partials/shop-theme-mp-tab.twig')
            )
        ;
        return [
            'tabs' => $tabsViewTransfer,
            'form' => $form->createView(),
        ];
    }
}
