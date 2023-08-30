<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 */
class EditController extends AbstractThemeController
{
    /**
     * @var string
     */
    public const FILE_SYSTEM_NAME = 'logo';

    /**
     * @var string
     */
    protected const PARAM_ID_THEME = 'id-theme';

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
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|array<string, mixed>
     */
    public function indexAction(Request $request)
    {
        $idShopTheme = $this->castId($request->query->get(static::PARAM_ID_THEME));

        $dataProvider = $this->getFactory()->createThemeFormDataProvider();
        $formData = $dataProvider->getData($idShopTheme);

        $form = $this
            ->getFactory()
            ->getThemeForm($formData)
            ->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->getFactory()->createThemeFormHandler()->handle($form, $idShopTheme);
            $this->addSuccessMessage('Theme successfully updated');

            return $this->redirectResponse(static::THEME_LIST_URL);
        }

        return [
            'form' => $form->createView(),
            'logoFileConstraintsInfoText' => $this->getLogoConstraintsInfoText(),
            'mpLogoFileConstraintsInfoText' => $this->getMPLogoConstraintsInfoText(),
            'backofficeLogoFileConstraintsInfoText' => $this->getBackofficeLogoConstraintsInfoText(),
        ];
    }

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function activateAction(Request $request): RedirectResponse
    {
        $idShopTheme = $this->castId($request->query->get(static::PARAM_ID_THEME));

        $form = $this->getFactory()->createActivateThemeForm()->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $this->addErrorMessage('CSRF token is not valid.');

            return $this->redirectResponseExternal(static::THEME_LIST_URL);
        }

        $activateShopThemeActionResponseTransfer = $this->getFactory()->getShopThemeFacade()->activateTheme($idShopTheme);

        if (!$activateShopThemeActionResponseTransfer->getIsSuccess()) {
            $this->addErrorMessage($activateShopThemeActionResponseTransfer->getErrorMessage() ?? static::DEFAULT_ERROR_MESSAGE);

            return $this->redirectResponseExternal(static::THEME_LIST_URL);
        }

        $this->addSuccessMessage(static::MESSAGE_PAGE_ACTIVATION_SUCCESS);

        return $this->redirectResponse(static::THEME_LIST_URL);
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

        $form = $this->getFactory()->createDeactivateThemeForm()->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $this->addErrorMessage('CSRF token is not valid.');

            return $this->redirectResponseExternal(static::THEME_LIST_URL);
        }

        $this->getFactory()->getShopThemeFacade()->deactivateTheme($idShopTheme);

        $this->addSuccessMessage(static::MESSAGE_PAGE_DEACTIVATION_SUCCESS);

        return $this->redirectResponse(static::THEME_LIST_URL);
    }
}
