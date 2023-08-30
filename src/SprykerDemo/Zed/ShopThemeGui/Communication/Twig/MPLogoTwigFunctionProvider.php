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

class MPLogoTwigFunctionProvider extends TwigFunctionProvider
{
    /**
     * @var string
     */
    public const FUNCTION_NAME = 'mpLogo';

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
    public function getMPLogo(
        Environment $environment,
        string $class = ''
    ): string {
        $shopThemeTransfer = $this->shopThemeFacade->getActiveTheme();
        $mpLogoUrl = $shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_MP_LOGO_FILE] ?? null;

        return $environment->render('@ShopThemeGui/Partials/mp-logo.twig', [
            'mpLogoUrl' => $mpLogoUrl,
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
        return [$this, 'getMPLogo'];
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
