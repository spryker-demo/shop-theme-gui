<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Twig;

use Spryker\Shared\Twig\TwigFunctionProvider;
use SprykerDemo\Zed\ShopThemeGui\Communication\Reader\UserStoreShopThemeDataReaderInterface;

class GuiThemeTwigFunctionProvider extends TwigFunctionProvider
{
    /**
     * @var string
     */
    protected const FUNCTION_NAME = 'guiTheme';

    /**
     * @var \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\UserStoreShopThemeDataReaderInterface
     */
    protected UserStoreShopThemeDataReaderInterface $userStoreShopThemeDataReader;

    /**
     * @param \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\UserStoreShopThemeDataReaderInterface $userStoreShopThemeDataReader
     */
    public function __construct(UserStoreShopThemeDataReaderInterface $userStoreShopThemeDataReader)
    {
        $this->userStoreShopThemeDataReader = $userStoreShopThemeDataReader;
    }

    /**
     * @return string
     */
    public function getFunctionName(): string
    {
        return static::FUNCTION_NAME;
    }

    /**
     * @return array<string, mixed>
     */
    public function getShopThemeData(): array
    {
        return $this->userStoreShopThemeDataReader->getShopThemeData()->toArray(true, true);
    }

    /**
     * @return callable
     */
    public function getFunction(): callable
    {
        return [$this, 'getShopThemeData'];
    }
}
