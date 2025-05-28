<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication;

use Generated\Shared\Transfer\ShopThemeTransfer;
use Orm\Zed\ShopTheme\Persistence\SpyShopThemeQuery;
use Spryker\Zed\Gui\Communication\Tabs\AbstractTabs;
use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Spryker\Zed\Kernel\Communication\Form\FormTypeInterface;
use Spryker\Zed\Translator\Business\TranslatorFacadeInterface;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ActivateThemeForm;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint\RequiredStoresConstraint;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint\UniqueShopThemeNameConstraint;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\Constraint\ValidStoreRelationConstraint;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\DeactivateThemeForm;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ShopThemeForm;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ThemeDeleteConfirmForm;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ThemeFormFileUploadEventSubscriber;
use SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeDataReader;
use SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeDataReaderInterface;
use SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ShopThemeStoreSourceReader;
use SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ShopThemeStoreSourceReaderInterface;
use SprykerDemo\Zed\ShopThemeGui\Communication\Table\ThemeTable;
use SprykerDemo\Zed\ShopThemeGui\Communication\Tabs\ShopThemeFormTabs;
use SprykerDemo\Zed\ShopThemeGui\Communication\Twig\BackofficeLogoTwigFunctionProvider;
use SprykerDemo\Zed\ShopThemeGui\Communication\Twig\GuiThemeTwigFunctionProvider;
use SprykerDemo\Zed\ShopThemeGui\Communication\Twig\MPLogoTwigFunctionProvider;
use SprykerDemo\Zed\ShopThemeGui\Dependency\Plugin\ShopThemeStoreSourcePluginInterface;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiDependencyProvider;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Validator\Constraint;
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
     * @return \Symfony\Component\EventDispatcher\EventSubscriberInterface
     */
    public function createThemeFormFileUploadEventSubscriber(): EventSubscriberInterface
    {
        return new ThemeFormFileUploadEventSubscriber();
    }

    /**
     * @return \Spryker\Zed\Gui\Communication\Tabs\AbstractTabs
     */
    public function createShopThemeFormTabs(): AbstractTabs
    {
        return new ShopThemeFormTabs();
    }

    /**
     * @return \Symfony\Component\Form\FormInterface
     */
    public function getActivateThemeForm(): FormInterface
    {
        return $this->getFormFactory()->create(ActivateThemeForm::class);
    }

    /**
     * @return \Symfony\Component\Form\FormInterface
     */
    public function getDeactivateThemeForm(): FormInterface
    {
        return $this->getFormFactory()->create(DeactivateThemeForm::class);
    }

    /**
     * @return \Orm\Zed\ShopTheme\Persistence\SpyShopThemeQuery
     */
    public function getShopThemeQuery(): SpyShopThemeQuery
    {
        return $this->getProvidedDependency(ShopThemeGuiDependencyProvider::QUERY_SHOP_THEME_QUERY);
    }

    /**
     * @return \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    public function getShopThemeFacade(): ShopThemeFacadeInterface
    {
        return $this->getProvidedDependency(ShopThemeGuiDependencyProvider::FACADE_SHOP_THEME);
    }

    /**
     * @param \Generated\Shared\Transfer\ShopThemeTransfer $shopThemeTransfer
     *
     * @return \Symfony\Component\Form\FormInterface
     */
    public function getThemeForm(ShopThemeTransfer $shopThemeTransfer): FormInterface
    {
        return $this->getFormFactory()->create(ShopThemeForm::class, $shopThemeTransfer);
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
     * @return \Twig\TwigFunction
     */
    public function createGuiThemeFunction(): TwigFunction
    {
        $functionProvider = $this->createGuiThemeTwigFunctionProvider();

        return new TwigFunction(
            $functionProvider->getFunctionName(),
            $functionProvider->getFunction(),
            $functionProvider->getOptions(),
        );
    }

    /**
     * @return \Symfony\Component\Validator\Constraint
     */
    public function createValidStoreRelationConstraint(): Constraint
    {
        return new ValidStoreRelationConstraint($this->getShopThemeFacade());
    }

    /**
     * @return \Symfony\Component\Validator\Constraint
     */
    public function createRequiredStoresConstraint(): Constraint
    {
        return new RequiredStoresConstraint();
    }

    /**
     * @return \Symfony\Component\Validator\Constraint
     */
    public function createUniqueShopThemeNameConstraint(): Constraint
    {
        return new UniqueShopThemeNameConstraint($this->getShopThemeFacade());
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ActiveShopThemeDataReaderInterface
     */
    public function createActiveShopThemeDataReader(): ActiveShopThemeDataReaderInterface
    {
        return new ActiveShopThemeDataReader(
            $this->createShopThemeStoreSourceReader(),
            $this->getShopThemeFacade(),
        );
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\Twig\BackofficeLogoTwigFunctionProvider
     */
    public function createBackofficeLogoTwigFunctionProvider(): BackofficeLogoTwigFunctionProvider
    {
        return new BackofficeLogoTwigFunctionProvider($this->createActiveShopThemeDataReader());
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\Twig\MPLogoTwigFunctionProvider
     */
    public function createMPLogoTwigFunctionProvider(): MPLogoTwigFunctionProvider
    {
        return new MPLogoTwigFunctionProvider($this->createActiveShopThemeDataReader());
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\Twig\GuiThemeTwigFunctionProvider
     */
    public function createGuiThemeTwigFunctionProvider(): GuiThemeTwigFunctionProvider
    {
        return new GuiThemeTwigFunctionProvider($this->createActiveShopThemeDataReader());
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Communication\Reader\ShopThemeStoreSourceReaderInterface
     */
    public function createShopThemeStoreSourceReader(): ShopThemeStoreSourceReaderInterface
    {
        return new ShopThemeStoreSourceReader(
            $this->getShopThemeStoreSourcePlugin(),
        );
    }

    /**
     * @return \SprykerDemo\Zed\ShopThemeGui\Dependency\Plugin\ShopThemeStoreSourcePluginInterface
     */
    public function getShopThemeStoreSourcePlugin(): ShopThemeStoreSourcePluginInterface
    {
        return $this->getProvidedDependency(ShopThemeGuiDependencyProvider::PLUGIN_SHOP_THEME_STORE_SOURCE);
    }

    /**
     * @return \Spryker\Zed\Translator\Business\TranslatorFacadeInterface
     */
    public function getTranslatorFacade(): TranslatorFacadeInterface
    {
        return $this->getProvidedDependency(ShopThemeGuiDependencyProvider::FACADE_TRANSLATOR);
    }
}
