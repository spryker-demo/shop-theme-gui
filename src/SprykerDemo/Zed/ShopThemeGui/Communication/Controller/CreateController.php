<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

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
            ->getThemeForm()
            ->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->getFactory()->createThemeFormHandler()->handle($form, null);
            $this->addSuccessMessage('Theme successfully created');

            return $this->redirectResponse(static::THEME_LIST_URL);
        }

        return [
            'form' => $form->createView(),
            'logoFileConstraintsInfoText' => $this->getLogoConstraintsInfoText(),
            'backofficeLogoFileConstraintsInfoText' => $this->getBackofficeLogoConstraintsInfoText(),
            'mpLogoFileConstraintsInfoText' => $this->getMPLogoConstraintsInfoText(),
        ];
    }
}
