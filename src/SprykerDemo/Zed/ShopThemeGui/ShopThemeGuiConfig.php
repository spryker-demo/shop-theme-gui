<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui;

use Spryker\Shared\Config\Config;
use Spryker\Shared\FileSystem\FileSystemConstants;
use Spryker\Zed\Kernel\AbstractBundleConfig;

class ShopThemeGuiConfig extends AbstractBundleConfig
{
    /**
     * @var string
     */
    protected const FILE_SYSTEM_NAME = 'logo';

    /**
     * @var string
     */
    public const THEME_NAME = 'name';

    /**
     * @var string
     */
    public const FRONTEND_GUI_CONFIG_STORAGE_NAME = 'FRONTEND_GUI';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_HEADER_COLOR = 'headerColor';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_HEADER_TOPBAR_COLOR = 'headerTopbarColor';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_HEADER_NAVIGATION_BACKGROUND = 'headerNavigationBackground';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_HEADER_NAVIGATION_TEXT_COLOR = 'headerNavigationTextColor';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_FOOTER_COLOR = 'footerColor';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_BUTTON_PRIMARY_COLOR = 'buttonPrimaryColor';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_BUTTON_SECONDARY_COLOR = 'buttonSecondaryColor';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_BACKGROUND = 'footerBottomLineBackground';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_TEXT_COLOR = 'footerBottomLineTextColor';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_LOGO_FILE = 'logoUrl';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE = 'backofficeLogoUrl';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_MP_LOGO_FILE = 'mpLogoUrl';

    /**
     * @api
     *
     * @return string
     */
    public function getFileSystemName(): string
    {
        return static::FILE_SYSTEM_NAME;
    }

    /**
     * @api
     *
     * @param string $fileSystemName
     *
     * @return array
     */
    public function getFileSystemConfigByName(string $fileSystemName): array
    {
        return Config::get(FileSystemConstants::FILESYSTEM_SERVICE)[$fileSystemName];
    }

    /**
     * @api
     *
     * @return array<string>
     */
    public function getFileSystemWriterConfig(): array
    {
        return [
            'ACL' => 'public-read',
        ];
    }
}
