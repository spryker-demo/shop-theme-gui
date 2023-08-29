<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Controller;

use Spryker\Zed\Kernel\Communication\Controller\AbstractController;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ThemeForm;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 */
abstract class AbstractThemeController extends AbstractController
{
    /**
     * @var string
     */
    public const THEME_LIST_URL = '/shop-theme-gui';

    /**
     * @return string
     */
    protected function getLogoConstraintsInfoText(): string
    {
        return $this->getFileConstraintsInfoText()
            . '. Recommended size: 230(px) x 69(px)';
    }

    /**
     * @return string
     */
    protected function getBackofficeLogoConstraintsInfoText(): string
    {
        return $this->getFileConstraintsInfoText()
            . '. Recommended size: 290(px) x 77(px)';
    }

    /**
     * @return string
     */
    protected function getMPLogoConstraintsInfoText(): string
    {
        return $this->getFileConstraintsInfoText()
            . '. Recommended size: 200(px) x 72(px)';
    }

    /**
     * @return string
     */
    protected function getFileConstraintsInfoText(): string
    {
        return 'Allowed file types: '
            . implode(', ', array_map(static function ($item) {
                return explode('/', $item)[1];
            }, ThemeForm::LOGO_ALLOWED_MIME_TYPES))
            . ' (Max size: ' . ThemeForm::LOGO_MAX_IMAGE_SIZE . ')';
    }
}
