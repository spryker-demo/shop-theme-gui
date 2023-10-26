<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Twig;

use Spryker\Shared\Twig\TwigFunctionProvider;
use SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeDataReaderInterface;

class GuiThemeTwigFunctionProvider extends TwigFunctionProvider
{
    /**
     * @var string
     */
    protected const FUNCTION_NAME = 'guiTheme';

    /**
     * @var \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeDataReaderInterface
     */
    protected ActiveShopThemeDataReaderInterface $activeShopThemeDataReader;

    /**
     * @param \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeDataReaderInterface $activeShopThemeDataReader
     */
    public function __construct(ActiveShopThemeDataReaderInterface $activeShopThemeDataReader)
    {
        $this->activeShopThemeDataReader = $activeShopThemeDataReader;
    }

    /**
     * @return string
     */
    public function getFunctionName(): string
    {
        return static::FUNCTION_NAME;
    }

    /**
     * @return \Generated\Shared\Transfer\ShopThemeDataTransfer
     */
    public function getShopThemeData(): array
    {
        return $this->activeShopThemeDataReader->getShopThemeData()->toArray(true, true);
    }

    /**
     * @return callable
     */
    public function getFunction(): callable
    {
        return [$this, 'getShopThemeData'];
    }
}
