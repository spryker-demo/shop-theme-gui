<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use Generated\Shared\Transfer\ShopThemeYvesTransfer;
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
            ->getThemeForm((new ShopThemeTransfer())
                ->setShopThemeData((new ShopThemeDataTransfer())->setShopThemeYves(new ShopThemeYvesTransfer())))
            ->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $shopThemeResponseTransfer = $this->getFactory()->getShopThemeFacade()->saveShopTheme($form->getData());
            if ($shopThemeResponseTransfer->getIsSuccess()) {
                $this->addSuccessMessage(static::SHOP_THEME_CREATE_SUCCESS_MESSAGE);

                return $this->redirectResponse(RoutingConstants::THEME_LIST_URL);
            }

            $this->addErrorMessage($shopThemeResponseTransfer->getErrorMessage() ?? static::SHOP_THEME_CREATE_ERROR_MESSAGE);
        }

        return [
            'tabs' => $this->getFactory()->createShopThemeFormTabs()->createView(),
            'form' => $form->createView(),
        ];
    }
}
