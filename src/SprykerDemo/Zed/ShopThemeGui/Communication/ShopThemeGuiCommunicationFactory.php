<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication;

use Orm\Zed\ShopTheme\Persistence\SpyShopThemeQuery;
use Spryker\Service\FileSystem\FileSystemServiceInterface;
use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Spryker\Zed\Kernel\Communication\Form\FormTypeInterface;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ActivateThemeForm;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\DataProvider\ThemeFormDataProvider;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\DeactivateThemeForm;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ThemeDeleteConfirmForm;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ThemeForm;
use SprykerDemo\Zed\ShopThemeGui\Communication\FormHandler\ThemeFormHandler;
use SprykerDemo\Zed\ShopThemeGui\Communication\FormHandler\ThemeFormHandlerInterface;
use SprykerDemo\Zed\ShopThemeGui\Communication\Table\ThemeTable;
use SprykerDemo\Zed\ShopThemeGui\Communication\Twig\BackofficeLogoTwigFunctionProvider;
use SprykerDemo\Zed\ShopThemeGui\Communication\Twig\MPLogoTwigFunctionProvider;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiDependencyProvider;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Twig\TwigFunction;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig getConfig()
 */
class ShopThemeGuiCommunicationFactory extends AbstractCommunicationFactory
{
    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\Table\ThemeTable
     */
    public function createThemeTable(): ThemeTable
    {
        return new ThemeTable($this->getShopThemeQuery());
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\FormHandler\ThemeFormHandlerInterface
     */
    public function createThemeFormHandler(): ThemeFormHandlerInterface
    {
        return new ThemeFormHandler(
            $this->getFileSystemService(),
            $this->getShopThemeFacade(),
            $this->getConfig(),
        );
    }

    /**
     * @return \Symfony\Component\Form\FormInterface
     */
    public function createActivateThemeForm(): FormInterface
    {
        return $this->getFormFactory()->create(ActivateThemeForm::class);
    }

    /**
     * @return \Symfony\Component\Form\FormInterface
     */
    public function createDeactivateThemeForm(): FormInterface
    {
        return $this->getFormFactory()->create(DeactivateThemeForm::class);
    }

    /**
     * @return \Orm\Zed\ShopTheme\Persistence\SpyShopThemeQuery
     */
    public function getShopThemeQuery(): SpyShopThemeQuery
    {
        return $this->getProvidedDependency(ShopThemeGuiDependencyProvider::SHOP_THEME_QUERY);
    }

    /**
     * @return \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    public function getShopThemeFacade(): ShopThemeFacadeInterface
    {
        return $this->getProvidedDependency(ShopThemeGuiDependencyProvider::SHOP_THEME_FACADE);
    }

    /**
     * @return \Symfony\Component\Form\FormFactoryInterface
     */
    public function getFormFactory(): FormFactoryInterface
    {
        return parent::getFormFactory();
    }

    /**
     * @param array $data
     * @param array $options
     *
     * @return \Symfony\Component\Form\FormInterface
     */
    public function getThemeForm(array $data = [], array $options = []): FormInterface
    {
        return $this->getFormFactory()->create(ThemeForm::class, $data);
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\Form\DataProvider\ThemeFormDataProvider
     */
    public function createThemeFormDataProvider(): ThemeFormDataProvider
    {
        return new ThemeFormDataProvider($this->getShopThemeFacade());
    }

    /**
     * @return \Spryker\Service\FileSystem\FileSystemServiceInterface
     */
    public function getFileSystemService(): FileSystemServiceInterface
    {
        return $this->getProvidedDependency(ShopThemeGuiDependencyProvider::SERVICE_FILE_SYSTEM);
    }

    /**
     * @return \Symfony\Component\Form\FormInterface
     */
    public function getThemeDeleteConfirmForm(): FormInterface
    {
        return $this->getFormFactory()->create(ThemeDeleteConfirmForm::class);
    }

    /**
     * @return \Spryker\Zed\Kernel\Communication\Form\FormTypeInterface
     */
    public function getStoreRelationFormTypePlugin(): FormTypeInterface
    {
        return $this->getProvidedDependency(ShopThemeGuiDependencyProvider::PLUGIN_STORE_RELATION_FORM_TYPE);
    }

    /**
     * @return \Twig\TwigFunction
     */
    public function createBackofficeLogoTwigFunction(): TwigFunction
    {
        $functionProvider = $this->createBackofficeLogoTwigFunctionProvider();

        return new TwigFunction(
            $functionProvider->getFunctionName(),
            $functionProvider->getFunction(),
            $functionProvider->getOptions(),
        );
    }

    /**
     * @return \Twig\TwigFunction
     */
    public function createMPLogoTwigFunction(): TwigFunction
    {
        $functionProvider = $this->createMPLogoTwigFunctionProvider();

        return new TwigFunction(
            $functionProvider->getFunctionName(),
            $functionProvider->getFunction(),
            $functionProvider->getOptions(),
        );
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\Twig\BackofficeLogoTwigFunctionProvider
     */
    public function createBackofficeLogoTwigFunctionProvider(): BackofficeLogoTwigFunctionProvider
    {
        return new BackofficeLogoTwigFunctionProvider($this->getShopTHemeFacade());
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\Twig\MPLogoTwigFunctionProvider
     */
    public function createMPLogoTwigFunctionProvider(): MPLogoTwigFunctionProvider
    {
        return new MPLogoTwigFunctionProvider($this->getShopTHemeFacade());
    }
}
