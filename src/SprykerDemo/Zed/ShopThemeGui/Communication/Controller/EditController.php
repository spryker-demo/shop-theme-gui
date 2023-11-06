<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
use Generated\Shared\Transfer\ShopThemeResponseTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 */
class EditController extends BaseSaveController
{
    /**
     * @var string
     */
    public const MESSAGE_PAGE_ACTIVATION_SUCCESS = 'Theme was activated successfully.';

    /**
     * @var string
     */
    public const MESSAGE_PAGE_DEACTIVATION_SUCCESS = 'Theme was deactivated successfully.';

    /**
     * @var string
     */
    protected const DEFAULT_ERROR_MESSAGE = 'shop-themes.error.update_failed';

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function activateAction(Request $request): RedirectResponse
    {
        $idShopTheme = $this->castId($request->query->get(static::PARAM_ID_THEME));

        $form = $this->getFactory()->getActivateThemeForm()->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $this->addErrorMessage('CSRF token is not valid.');

            return $this->redirectResponseExternal(RoutingConstants::THEME_LIST_URL);
        }

        $activateShopThemeActionResponseTransfer = $this->getFactory()->getShopThemeFacade()->activateThemeById($idShopTheme);

        if (!$activateShopThemeActionResponseTransfer->getIsSuccess()) {
            $this->addErrorMessage($activateShopThemeActionResponseTransfer->getErrorMessage() ?? static::DEFAULT_ERROR_MESSAGE);

            return $this->redirectResponseExternal(RoutingConstants::THEME_LIST_URL);
        }

        $this->addSuccessMessage(static::MESSAGE_PAGE_ACTIVATION_SUCCESS);

        return $this->redirectResponse(RoutingConstants::THEME_LIST_URL);
    }

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|array
     */

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function deactivateAction(Request $request): RedirectResponse
    {
        $idShopTheme = $this->castId($request->query->get(static::PARAM_ID_THEME));

        $form = $this->getFactory()->getDeactivateThemeForm()->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $this->addErrorMessage('CSRF token is not valid.');

            return $this->redirectResponseExternal(RoutingConstants::THEME_LIST_URL);
        }

        $this->getFactory()->getShopThemeFacade()->deactivateThemeById($idShopTheme);

        $this->addSuccessMessage(static::MESSAGE_PAGE_DEACTIVATION_SUCCESS);

        return $this->redirectResponse(RoutingConstants::THEME_LIST_URL);
    }

    /**
     * @param \Generated\Shared\Transfer\ShopThemeTransfer $shopThemeTransfer
     *
     * @return \Generated\Shared\Transfer\ShopThemeResponseTransfer
     */
    protected function saveShopTheme(ShopThemeTransfer $shopThemeTransfer): ShopThemeResponseTransfer
    {
        return $this->getFactory()->getShopThemeFacade()->saveShopTheme($shopThemeTransfer);
    }

    /**
     * @param int $idShopTheme
     *
     * @return \Generated\Shared\Transfer\ShopThemeTransfer|null
     */
    protected function findShopThemeTransfer(int $idShopTheme): ?ShopThemeTransfer
    {
        return $this->getFactory()->getShopThemeFacade()->findShopTheme(
            (new ShopThemeCriteriaTransfer())
                ->setIdShopTheme($idShopTheme)
                ->setWithStoreRelations(true),
        );
    }
}
