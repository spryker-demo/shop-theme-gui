<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 */
class CreateController extends AbstractThemeController
{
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
                $this->addSuccessMessage('Theme successfully created');

                return $this->redirectResponse(static::THEME_LIST_URL);
            }

            $this->addErrorMessage($shopThemeResponseTransfer->getErrorMessage());
        }

        return [
            'form' => $form->createView(),
            'logoFileConstraintsInfoText' => $this->getLogoConstraintsInfoText(),
            'backofficeLogoFileConstraintsInfoText' => $this->getBackofficeLogoConstraintsInfoText(),
            'mpLogoFileConstraintsInfoText' => $this->getMPLogoConstraintsInfoText(),
        ];
    }
}
