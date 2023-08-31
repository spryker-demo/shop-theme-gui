<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 */
class IndexController extends AbstractThemeController
{
    /**
     * @var string
     */
    public const THEME_LIST_URL = '/shop-theme-gui';

    /**
     * @var string
     */
    protected const PARAM_ID_THEME = 'id-theme';

    /**
     * @return array<string, mixed>
     */
    public function indexAction(): array
    {
        $table = $this->getFactory()
            ->createThemeTable();

        return $this->viewResponse([
            'themeTable' => $table->render(),
        ]);
    }

    /**
     * @return \Symfony\Component\HttpFoundation\JsonResponse
     */
    public function tableAction(): JsonResponse
    {
        $table = $this->getFactory()
            ->createThemeTable();

        return $this->jsonResponse($table->fetchData());
    }

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|array<string, mixed>
     */
    public function duplicateAction(Request $request)
    {
        $idShopTheme = $this->castId($request->query->get(static::PARAM_ID_THEME));
        $shopThemeTransfer = $this->getFactory()->getShopThemeFacade()->findShopThemeById($idShopTheme);

        if (!$shopThemeTransfer) {
            $this->addErrorMessage("Theme with id %s doesn't exist", ['%s' => $idShopTheme]);

            return $this->redirectResponse(static::THEME_LIST_URL);
        }

        $dataProvider = $this->getFactory()->createThemeFormDataProvider();
        $formData = $dataProvider->getData($idShopTheme);
        $form = $this->getFactory()->getThemeForm($formData)->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->getFactory()->createThemeFormHandler()->handle($form, null);
            $this->addSuccessMessage('Theme successfully duplicated');

            return $this->redirectResponse(static::THEME_LIST_URL);
        }

        return [
            'form' => $form->createView(),
            'logoFileConstraintsInfoText' => $this->getLogoConstraintsInfoText(),
            'mpLogoFileConstraintsInfoText' => $this->getMPLogoConstraintsInfoText(),
            'backofficeLogoFileConstraintsInfoText' => $this->getBackofficeLogoConstraintsInfoText(),
        ];
    }
}
