<?php

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Twig;

use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Spryker\Shared\Twig\TwigFunctionProvider;
use Spryker\Zed\Store\Business\StoreFacadeInterface;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;

class GuiThemeTwigFunctionProvider extends TwigFunctionProvider
{
    /**
     * @var \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    protected ShopThemeFacadeInterface $shopThemeFacade;

    /**
     * @var \Spryker\Zed\Store\Business\StoreFacadeInterface
     */
    protected StoreFacadeInterface $storeFacade;

    /**
     * @var string
     */
    public const FUNCTION_NAME = 'guiTheme';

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
     * @return string
     */
    public function getFunctionName(): string
    {
        return static::FUNCTION_NAME;
    }

    /**
     * @param \Twig\Environment $environment
     * @param string $class
     *
     * @return ShopThemeDataTransfer
     */
    public function getShopThemeData(): ShopThemeDataTransfer {
        $shopThemeTransfer = $this->shopThemeFacade->findActiveTheme($this->storeFacade->getCurrentStore(true));

        return $shopThemeTransfer && $shopThemeTransfer->getShopThemeData() ? $shopThemeTransfer->getShopThemeData() : new ShopThemeDataTransfer();
    }
    /**
     * @return callable
     */
    public function getFunction(): callable
    {
        return [$this, 'getShopThemeData'];
    }
}
