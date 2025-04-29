<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Twig;

use Spryker\Shared\Twig\TwigFunctionProvider;
use SprykerDemo\Zed\ShopThemeGui\Communication\Reader\UserStoreShopThemeDataReaderInterface;
use Twig\Environment;

class BackofficeLogoTwigFunctionProvider extends TwigFunctionProvider
{
    /**
     * @var string
     */
    protected const FUNCTION_NAME = 'backofficeLogo';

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
     * @param \Twig\Environment $environment
     * @param string $class
     *
     * @return string
     */
    public function getBackofficeLogo(
        Environment $environment,
        string $class = ''
    ): string {
        return $environment->render('@ShopThemeGui/Partials/backoffice-logo.twig', [
            'backofficeLogoUrl' => $this->userStoreShopThemeDataReader->getShopThemeData()->getBackofficeLogoUrl(),
            'class' => $class,
        ]);
    }

    /**
     * @return string
     */
    public function getFunctionName(): string
    {
        return static::FUNCTION_NAME;
    }

    /**
     * @return callable
     */
    public function getFunction(): callable
    {
        return [$this, 'getBackofficeLogo'];
    }

    /**
     * @return array<string, mixed>
     */
    public function getOptions(): array
    {
        return array_merge(parent::getOptions(), [
            'needs_environment' => true,
        ]);
    }
}
