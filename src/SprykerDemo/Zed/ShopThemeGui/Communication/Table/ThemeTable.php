<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Table;

use Orm\Zed\ShopTheme\Persistence\Map\SpyShopThemeTableMap;
use Orm\Zed\ShopTheme\Persistence\SpyShopTheme;
use Orm\Zed\ShopTheme\Persistence\SpyShopThemeQuery;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\Collection\ObjectCollection;
use Spryker\Service\UtilText\Model\Url\Url;
use Spryker\Zed\Gui\Communication\Table\AbstractTable;
use Spryker\Zed\Gui\Communication\Table\TableConfiguration;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ActivateThemeForm;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\DeactivateThemeForm;

class ThemeTable extends AbstractTable
{
    /**
     * @var string
     */
    protected const ACTIONS = 'Actions';

    /**
     * @var string
     */
    protected const COL_ID = 'id_shop_theme';

    /**
     * @var string
     */
    protected const COL_NAME = 'name';

    /**
     * @var string
     */
    protected const COL_STATUS = 'status';

    /**
     * @var string
     */
    protected const COL_STORE_RELATION = 'store_relation';

    /**
     * @uses \Orm\Zed\ShopTheme\Persistence\Map\SpyShopThemeTableMap::COL_STATUS_ACTIVE
     *
     * @var string
     */
    protected const STATUS_ACTIVE = 'active';

    /**
     * @uses \Orm\Zed\ShopTheme\Persistence\Map\SpyShopThemeTableMap::COL_STATUS_INACTIVE
     *
     * @var string
     */
    protected const STATUS_INACTIVE = 'inactive';

    /**
     * @var \Orm\Zed\ShopTheme\Persistence\SpyShopThemeQuery
     */
    protected SpyShopThemeQuery $shopThemeQuery;

    /**
     * @see \Spryker\Zed\User\Communication\Controller\EditController::confirmDeleteAction()
     *
     * @var string
     */
    protected const CONFIRM_DELETE_THEME_URL = '/shop-theme-gui/delete/confirm-delete';

    /**
     * @var string
     */
    protected const URL_THEME_ACTIVATE = '/shop-theme-gui/edit/activate';

    /**
     * @var string
     */
    protected const URL_THEME_DEACTIVATE = '/shop-theme-gui/edit/deactivate';

    /**
     * @var string
     */
    protected const PARAM_ID_THEME = 'id-theme';

    /**
     * @param \Orm\Zed\ShopTheme\Persistence\SpyShopThemeQuery $shopThemeQuery
     */
    public function __construct(SpyShopThemeQuery $shopThemeQuery)
    {
        $this->shopThemeQuery = $shopThemeQuery;
    }

    /**
     * @param \Spryker\Zed\Gui\Communication\Table\TableConfiguration $config
     *
     * @return \Spryker\Zed\Gui\Communication\Table\TableConfiguration
     */
    protected function configure(TableConfiguration $config): TableConfiguration
    {
        $config->setHeader([
            static::COL_ID => 'ID',
            static::COL_NAME => 'Name',
            static::COL_STATUS => 'Status',
            static::COL_STORE_RELATION => 'Stores',
            static::ACTIONS => static::ACTIONS,
        ]);

        $config->addRawColumn(static::ACTIONS);
        $config->addRawColumn(static::COL_STATUS);
        $config->addRawColumn(static::COL_STORE_RELATION);

        $config->setSortable([
            static::COL_ID,
            static::COL_NAME,
            static::COL_STATUS,
        ]);

        $config->setUrl('table');

        $config->setSearchable([
            SpyShopThemeTableMap::COL_NAME,
        ]);

        return $config;
    }

    /**
     * @return array<string>
     */
    protected function getCsvHeaders(): array
    {
        return [
            static::COL_ID => 'ID',
            static::COL_NAME => 'Name',
            static::COL_STATUS => 'Status',
        ];
    }

    /**
     * @param \Spryker\Zed\Gui\Communication\Table\TableConfiguration $config
     *
     * @return array<int, array<string, mixed>>
     */
    protected function prepareData(TableConfiguration $config): array
    {
        $query = $this->prepareQuery();

        /** @var \Propel\Runtime\Collection\ObjectCollection<\Orm\Zed\ShopTheme\Persistence\SpyShopTheme> $themesCollection */
        $themesCollection = $this->runQuery($query, $config, true);

        if ($themesCollection->count() < 1) {
            return [];
        }

        return $this->formatThemeCollection($themesCollection);
    }

    /**
     * @param \Orm\Zed\ShopTheme\Persistence\SpyShopTheme $ShopTheme
     *
     * @return string
     */
    protected function buildLinks(SpyShopTheme $ShopTheme): string
    {
        $buttons = [];
        $deleteUrl = Url::generate(static::CONFIRM_DELETE_THEME_URL, [
            static::PARAM_ID_THEME => $ShopTheme->getIdShopTheme(),
        ]);

        $buttons[] = $this->createDuplicateButton($ShopTheme->getIdShopTheme());
        $buttons[] = $this->generateEditButton('/shop-theme-gui/edit?id-theme=' . $ShopTheme->getIdShopTheme(), 'Edit');
        $buttons[] = $this->generateStatusChangeButton($ShopTheme);
        $buttons[] = $this->generateRemoveButton($deleteUrl, 'Delete');

        return implode(' ', $buttons);
    }

    /**
     * @param \Propel\Runtime\Collection\ObjectCollection $themeCollection
     *
     * @return array<int, array<string, mixed>>
     */
    protected function formatThemeCollection(ObjectCollection $themeCollection): array
    {
        $themeList = [];

        foreach ($themeCollection as $theme) {
            $themeList[] = $this->getThemeListRow($theme);
        }

        return $themeList;
    }

    /**
     * @param \Orm\Zed\ShopTheme\Persistence\SpyShopTheme $shopTheme
     *
     * @return array<string, mixed>
     */
    protected function getThemeListRow(SpyShopTheme $shopTheme): array
    {
        $themeRow = [];

        $themeRow[static::COL_ID] = $shopTheme->getIdShopTheme();
        $themeRow[static::COL_NAME] = $shopTheme->getName();
        $themeRow[static::COL_STATUS] = $this->generateStatusLabel($shopTheme->getStatus());
        $themeRow[static::COL_STORE_RELATION] = $this->getStoreNames($shopTheme->getSpyShopThemeStores());
        $themeRow[static::ACTIONS] = $this->buildLinks($shopTheme);

        return $themeRow;
    }

    /**
     * @return \Orm\Zed\ShopTheme\Persistence\SpyShopThemeQuery
     */
    protected function prepareQuery(): SpyShopThemeQuery
    {
        $query = $this
            ->shopThemeQuery
            ->orderByStatus(Criteria::DESC);

        return $query;
    }

    /**
     * @param string|null $status
     *
     * @return string
     */
    public function generateStatusLabel(?string $status): string
    {
        $statusLabels = [
            static::STATUS_ACTIVE => $this->generateLabel('Active', 'label-success'),
            static::STATUS_INACTIVE => $this->generateLabel('Inactive', 'label-danger'),
        ];

        return $statusLabels[$status] ?? '';
    }

    /**
     * @param \Orm\Zed\ShopTheme\Persistence\SpyShopTheme $shopTheme
     *
     * @return string
     */
    protected function generateStatusChangeButton(SpyShopTheme $shopTheme): string
    {
        if ($shopTheme->getStatus() === static::STATUS_ACTIVE) {
            return $this->generateFormButton(
                Url::generate(
                    static::URL_THEME_DEACTIVATE,
                    [
                    static::PARAM_ID_THEME => $shopTheme->getIdShopTheme(),
                        ],
                ),
                'Deactivate',
                DeactivateThemeForm::class,
            );
        }

        return $this->generateFormButton(
            Url::generate(static::URL_THEME_ACTIVATE, [
                static::PARAM_ID_THEME => $shopTheme->getIdShopTheme(),
            ]),
            'Activate',
            ActivateThemeForm::class,
            [
                static::BUTTON_CLASS => 'btn-outline',
            ],
        );
    }

    /**
     * @param int $idShopTheme
     *
     * @return string
     */
    protected function createDuplicateButton(int $idShopTheme): string
    {
        $duplicateThemeUrl = Url::generate(
            '/shop-theme-gui/duplicate',
            [
                static::PARAM_ID_THEME => $idShopTheme,
            ],
        );

        return $this->generateEditButton($duplicateThemeUrl, 'Duplicate');
    }

    /**
     * @param \Propel\Runtime\Collection\ObjectCollection<\Orm\Zed\ShopTheme\Persistence\SpyShopThemeStore> $shopThemeStoreEntities
     *
     * @return string
     */
    protected function getStoreNames(ObjectCollection $shopThemeStoreEntities): string
    {
        $storeNames = [];
        foreach ($shopThemeStoreEntities as $shopThemeStoreEntity) {
            $storeNames[] = sprintf(
                '<span class="label label-info">%s</span>',
                $shopThemeStoreEntity->getSpyStore()->getName(),
            );
        }

        return implode(' ', $storeNames);
    }
}
