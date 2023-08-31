<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Twig;

use Spryker\Shared\Twig\TwigFunctionProvider;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig;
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
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     */
    public function __construct(ShopThemeFacadeInterface $shopThemeFacade)
    {
        $this->shopThemeFacade = $shopThemeFacade;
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
        $shopThemeTransfer = $this->shopThemeFacade->getActiveTheme();
        $backofficeLogoUrl = $shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE] ?? null;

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
