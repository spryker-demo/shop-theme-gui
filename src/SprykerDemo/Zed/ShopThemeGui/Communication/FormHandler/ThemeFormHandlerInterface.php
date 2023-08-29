<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\FormHandler;

use Symfony\Component\Form\FormInterface;

interface ThemeFormHandlerInterface
{
    /**
     * @param \Symfony\Component\Form\FormInterface $form
     * @param int|null $idShopTheme
     *
     * @return void
     */
    public function handle(FormInterface $form, ?int $idShopTheme): void;
}
