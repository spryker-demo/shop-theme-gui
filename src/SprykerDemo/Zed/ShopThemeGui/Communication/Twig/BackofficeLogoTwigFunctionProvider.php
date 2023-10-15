<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Twig;

use Spryker\Shared\Twig\TwigFunctionProvider;
use Spryker\Zed\Store\Business\StoreFacadeInterface;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;
use Twig\Environment;

class BackofficeLogoTwigFunctionProvider extends TwigFunctionProvider
{
    /**
     * @var string
     */
    public const FUNCTION_NAME = 'backofficeLogo';

    /**
     * @var \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    protected ShopThemeFacadeInterface $shopThemeFacade;

    /**
     * @var \Spryker\Zed\Store\Business\StoreFacadeInterface
     */
    protected StoreFacadeInterface $storeFacade;

    /**
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     * @param \Spryker\Zed\Store\Business\StoreFacadeInterface $storeFacade
     */
    public function __construct(ShopThemeFacadeInterface $shopThemeFacade, StoreFacadeInterface $storeFacade)
    {
        $this->shopThemeFacade = $shopThemeFacade;
        $this->storeFacade = $storeFacade;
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
        $shopThemeTransfer = $this->shopThemeFacade->findActiveTheme($this->storeFacade->getCurrentStore(true));
        $backofficeLogoUrl = $shopThemeTransfer && $shopThemeTransfer->getShopThemeData() ? $shopThemeTransfer->getShopThemeData()->getBackofficeLogoUrl() : null;

        return $environment->render('@ShopThemeGui/Partials/backoffice-logo.twig', [
            'backofficeLogoUrl' => $backofficeLogoUrl,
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
