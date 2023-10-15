<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
use Generated\Shared\Transfer\ShopThemeResponseTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use Spryker\Zed\Kernel\Communication\Controller\AbstractController;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 */
class BaseSaveController extends AbstractController
{
    /**
     * @var string
     */
    protected const PARAM_ID_THEME = 'id-theme';

    /**
     * @var string
     */
    protected const SHOP_THEME_SAVED_SUCCESS_MESSAGE = 'Theme successfully updated.';

    /**
     * @var string
     */
    protected const SHOP_THEME_SAVE_ERROR_MESSAGE = 'Shop theme was not saved successfully.';

    /**
     * @var string
     */
    protected const SHOP_THEME_NOT_FOUND_MESSAGE = 'Theme with id %s doesn\'t exist';

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|array<string, mixed>
     */
    public function indexAction(Request $request): RedirectResponse|array
    {
        $idShopTheme = $this->castId($request->query->get(static::PARAM_ID_THEME));

        $shopThemeTransfer = $this->getFactory()->getShopThemeFacade()->findShopTheme(
            (new ShopThemeCriteriaTransfer())
                ->setIdShopTheme($idShopTheme)
                ->setWithStoreRelations(true),
        );

        if (!$shopThemeTransfer) {
            $this->addErrorMessage(static::SHOP_THEME_NOT_FOUND_MESSAGE, ['%s' => $idShopTheme]);

            return $this->redirectResponse(ShopThemeGuiConfig::THEME_LIST_URL);
        }

        $form = $this
            ->getFactory()
            ->getThemeForm($shopThemeTransfer)
            ->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var \Generated\Shared\Transfer\ShopThemeTransfer $shopThemeTransfer */
            $shopThemeTransfer = $form->getData();
            $shopThemeResponseTransfer = $this->executeSubmission($shopThemeTransfer);

            if ($shopThemeResponseTransfer->getIsSuccess()) {
                $this->addSuccessMessage(static::SHOP_THEME_SAVED_SUCCESS_MESSAGE);

                return $this->redirectResponse(ShopThemeGuiConfig::THEME_LIST_URL);
            }

            $this->addErrorMessage($shopThemeResponseTransfer->getErrorMessage() ?? static::SHOP_THEME_SAVE_ERROR_MESSAGE);
        }

        return [
            'form' => $form->createView(),
        ];
    }

    /**
     * @param \Generated\Shared\Transfer\ShopThemeTransfer $shopThemeTransfer
     *
     * @return \Generated\Shared\Transfer\ShopThemeResponseTransfer
     */
    protected function executeSubmission(ShopThemeTransfer $shopThemeTransfer): ShopThemeResponseTransfer
    {
        return $this->getFactory()->getShopThemeFacade()->saveShopTheme($shopThemeTransfer);
    }
}
