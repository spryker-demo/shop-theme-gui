<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui;

use Orm\Zed\ShopTheme\Persistence\SpyShopThemeQuery;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Communication\Form\FormTypeInterface;
use Spryker\Zed\Kernel\Container;
use SprykerDemo\Zed\ShopThemeGui\Dependency\Plugin\ShopThemeStoreSourcePluginInterface;
use SprykerDemo\Zed\ShopThemeGui\Exception\MissingShopThemeStoreSourcePluginException;
use SprykerDemo\Zed\ShopThemeGui\Exception\MissingStoreRelationFormTypePluginException;

class ShopThemeGuiDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const QUERY_SHOP_THEME_QUERY = 'QUERY_SHOP_THEME_QUERY';

    /**
     * @var string
     */
    public const FACADE_SHOP_THEME = 'FACADE_SHOP_THEME';

    /**
     * @var string
     */
    public const PLUGIN_STORE_RELATION_FORM_TYPE = 'PLUGIN_STORE_RELATION_FORM_TYPE';

    /**
     * @var string
     */
    public const PLUGIN_SHOP_THEME_STORE_SOURCE = 'PLUGIN_SHOP_THEME_STORE_SOURCE';

    /**
     * @var string
     */
    public const FACADE_TRANSLATOR = 'FACADE_TRANSLATOR';

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    public function provideCommunicationLayerDependencies(Container $container): Container
    {
        $container = $this->addShopThemeFacade($container);
        $container = $this->addShopThemeQuery($container);
        $container = $this->addStoreRelationFormTypePlugin($container);
        $container = $this->addTranslatorFacade($container);
        $container = $this->addShopThemeStoreSourcePlugin($container);

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addShopThemeFacade(Container $container): Container
    {
        $container->set(static::FACADE_SHOP_THEME, function (Container $container) {
            return $container->getLocator()->shopTheme()->facade();
        });

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addShopThemeQuery(Container $container): Container
    {
        $container->set(static::QUERY_SHOP_THEME_QUERY, $container->factory(function (): SpyShopThemeQuery {
            return SpyShopThemeQuery::create();
        }));

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addStoreRelationFormTypePlugin(Container $container): Container
    {
        $container->set(static::PLUGIN_STORE_RELATION_FORM_TYPE, function () {
            return $this->getStoreRelationFormTypePlugin();
        });

        return $container;
    }

    /**
     * @throws \SprykerDemo\Zed\ShopThemeGui\Exception\MissingStoreRelationFormTypePluginException
     *
     * @return \Spryker\Zed\Kernel\Communication\Form\FormTypeInterface
     */
    protected function getStoreRelationFormTypePlugin(): FormTypeInterface
    {
        throw new MissingStoreRelationFormTypePluginException(
            sprintf(
                'Missing instance of %s! You need to configure StoreRelationFormType ' .
                'in your own ShopThemeGuiDependencyProvider::getStoreRelationFormTypePlugin() ' .
                'to be able to manage shop themes.',
                FormTypeInterface::class,
            ),
        );
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addTranslatorFacade(Container $container): Container
    {
        $container->set(static::FACADE_TRANSLATOR, function (Container $container) {
            return $container->getLocator()->translator()->facade();
        });

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addShopThemeStoreSourcePlugin(Container $container): Container
    {
        $container->set(static::PLUGIN_SHOP_THEME_STORE_SOURCE, function () {
            return $this->getShopThemeStoreSourcePlugin();
        });

        return $container;
    }

    /**
     * @throws \SprykerDemo\Zed\ShopThemeGui\Exception\MissingShopThemeStoreSourcePluginException
     *
     * @return \SprykerDemo\Zed\ShopThemeGui\Dependency\Plugin\ShopThemeStoreSourcePluginInterface
     */
    protected function getShopThemeStoreSourcePlugin(): ShopThemeStoreSourcePluginInterface
    {
        throw new MissingShopThemeStoreSourcePluginException(
            sprintf(
                'Missing instance of %s! You need to configure ShopThemeStoreSourcePlugin ' .
                'in your own ShopThemeGuiDependencyProvider::getShopThemeStoreSourcePlugin() ' .
                'to be able to manage shop themes.',
                ShopThemeStoreSourcePluginInterface::class,
            ),
        );
    }
}
