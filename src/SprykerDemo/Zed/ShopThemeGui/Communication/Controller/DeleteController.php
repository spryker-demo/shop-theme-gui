<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Generated\Shared\Transfer\ShopThemeCriteriaTransfer;
use Spryker\Zed\Kernel\Communication\Controller\AbstractController;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 */
class DeleteController extends AbstractController
{
    /**
     * @var string
     */
    protected const PARAM_ID_THEME = 'id-theme';

    /**
     * @var string
     */
    public const MESSAGE_ID_THEME_EXTRACT_ERROR = 'Missing theme id!';

    /**
     * @var string
     */
    protected const MESSAGE_THEME_NOT_FOUND = "Theme couldn't be found";

    /**
     * @var string
     */
    public const MESSAGE_THEME_DELETE_SUCCESS = 'Theme was deleted successfully.';

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|array<string, mixed>
     */
    public function confirmDeleteAction(Request $request)
    {
        $idShopTheme = $this->castId($request->query->get(static::PARAM_ID_THEME));

        if (!$idShopTheme) {
            $this->addErrorMessage(static::MESSAGE_ID_THEME_EXTRACT_ERROR);

            return $this->redirectResponse(ShopThemeGuiConfig::THEME_LIST_URL);
        }

        $shopThemeTransfer = $this->getFactory()->getShopThemeFacade()->findShopTheme(
            (new ShopThemeCriteriaTransfer())->setIdShopTheme($idShopTheme),
        );

        if (!$shopThemeTransfer) {
            $this->addErrorMessage(static::MESSAGE_THEME_NOT_FOUND);

            return $this->redirectResponse(ShopThemeGuiConfig::THEME_LIST_URL);
        }

        $userDeleteConfirmForm = $this->getFactory()->getThemeDeleteConfirmForm();

        return $this->viewResponse([
            'themeDeleteConfirmForm' => $userDeleteConfirmForm->createView(),
            'theme' => $shopThemeTransfer,
        ]);
    }

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @throws \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function indexAction(Request $request): RedirectResponse
    {
        if (!$request->isMethod(Request::METHOD_DELETE)) {
            throw new MethodNotAllowedHttpException([Request::METHOD_DELETE], 'This action requires a DELETE request.');
        }

        $themeDeleteConfirmForm = $this->getFactory()->getThemeDeleteConfirmForm()->handleRequest($request);

        if (!$themeDeleteConfirmForm->isSubmitted() || !$themeDeleteConfirmForm->isValid()) {
            $this->addErrorMessage('CSRF token is not valid.');

            return $this->redirectResponseExternal(ShopThemeGuiConfig::THEME_LIST_URL);
        }

        $idConfig = $this->castId($request->request->get(static::PARAM_ID_THEME));

        if (!$idConfig) {
            $this->addErrorMessage(static::MESSAGE_ID_THEME_EXTRACT_ERROR);

            return $this->redirectResponse(ShopThemeGuiConfig::THEME_LIST_URL);
        }
        $this->getFactory()->getShopThemeFacade()->deleteShopThemeById($idConfig);

        $this->addSuccessMessage(static::MESSAGE_THEME_DELETE_SUCCESS);

        return $this->redirectResponse(ShopThemeGuiConfig::THEME_LIST_URL);
    }
}
