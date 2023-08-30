<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\FormHandler;

use Generated\Shared\Transfer\FileSystemContentTransfer;
use Generated\Shared\Transfer\FileSystemDeleteTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use Ramsey\Uuid\Uuid;
use Spryker\Service\FileSystem\FileSystemServiceInterface;
use SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface;
use SprykerDemo\Zed\ShopThemeGui\Communication\Form\ThemeForm;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ThemeFormHandler implements ThemeFormHandlerInterface
{
    /**
     * @var \Spryker\Service\FileSystem\FileSystemServiceInterface
     */
    protected FileSystemServiceInterface $fileSystemService;

    /**
     * @var \SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig
     */
    protected ShopThemeGuiConfig $config;

    /**
     * @var \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface
     */
    protected ShopThemeFacadeInterface $shopThemeFacade;

    /**
     * @var string
     */
    public const FILE_SYSTEM_NAME = 'logo';

    /**
     * @param \Spryker\Service\FileSystem\FileSystemServiceInterface $fileSystemService
     * @param \SprykerDemo\Zed\ShopTheme\Business\ShopThemeFacadeInterface $shopThemeFacade
     * @param \SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig $config
     */
    public function __construct(
        FileSystemServiceInterface $fileSystemService,
        ShopThemeFacadeInterface $shopThemeFacade,
        ShopThemeGuiConfig $config
    ) {
        $this->fileSystemService = $fileSystemService;
        $this->shopThemeFacade = $shopThemeFacade;
        $this->config = $config;
    }

    /**
     * @param \Symfony\Component\Form\FormInterface $form
     * @param int|null $idShopTheme
     *
     * @return void
     */
    public function handle(FormInterface $form, ?int $idShopTheme): void
    {
        $formData = $form->getData();
        $formData = $this->setDefaultColor($formData);

        $shopThemeTransfer = (new ShopThemeTransfer())
            ->setIdShopTheme($idShopTheme)
            ->setName($formData[ThemeForm::FIELD_THEME_NAME])
            ->setData($formData['data'] ?? $formData)
            ->setStoreRelation($formData[ThemeForm::FIELD_STORE_RELATION]);

        $shopLogoUrl = $this->uploadFile($formData[ThemeForm::FRONTEND_GUI_FIELD_LOGO_FILE])
            ?? $shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_LOGO_FILE] ?? null;
        $backofficeLogoUrl = $this->uploadFile($formData[ThemeForm::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE])
            ?? $shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE] ?? null;
        $mpLogoUrl = $this->uploadFile($formData[ThemeForm::FRONTEND_GUI_FIELD_MP_LOGO_FILE])
            ?? $shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_MP_LOGO_FILE] ?? null;

        if ($formData[ThemeForm::FRONTEND_GUI_FIELD_LOGO_FILE_DELETE]) {
            $this->deleteFile($shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_LOGO_FILE] ?? null);
            $shopLogoUrl = null;
        }

        if ($formData[ThemeForm::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE_DELETE]) {
            $this->deleteFile($shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE] ?? null);
            $backofficeLogoUrl = null;
        }

        if ($formData[ThemeForm::FRONTEND_GUI_FIELD_MP_LOGO_FILE_DELETE]) {
            $this->deleteFile($shopThemeTransfer->getData()[ShopThemeGuiConfig::FRONTEND_GUI_FIELD_MP_LOGO_FILE] ?? null);
            $mpLogoUrl = null;
        }

        $this->unsetDeleteFields($formData);

        $shopThemeTransfer->setData(array_merge(
            $formData,
            [
                ShopThemeGuiConfig::FRONTEND_GUI_FIELD_LOGO_FILE => $shopLogoUrl,
                ShopThemeGuiConfig::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE => $backofficeLogoUrl,
                ShopThemeGuiConfig::FRONTEND_GUI_FIELD_MP_LOGO_FILE => $mpLogoUrl,
            ],
        ));

        $this->shopThemeFacade->saveShopTheme($shopThemeTransfer);
    }

    /**
     * @param array<string, mixed> $formData
     *
     * @return void
     */
    protected function unsetDeleteFields(array &$formData): void
    {
        unset(
            $formData[ShopThemeTransfer::STATUS],
            $formData[ShopThemeTransfer::DATA],
            $formData[ShopThemeTransfer::ID_SHOP_THEME],
            $formData[ShopThemeTransfer::NAME],
            $formData[ThemeForm::FRONTEND_GUI_FIELD_LOGO_FILE_DELETE],
            $formData[ThemeForm::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE_DELETE],
            $formData[ThemeForm::FRONTEND_GUI_FIELD_MP_LOGO_FILE_DELETE],
        );
    }

    /**
     * @param array<string, mixed> $formData
     *
     * @return array<string, mixed>
     */
    protected function setDefaultColor(mixed $formData): array
    {
        $tabColorKey = [
            'headerColor' => 'headerColor',
            'headerTopbarColor' => 'headerTopbarColor',
            'headerNavigationBackground' => 'headerNavigationBackground',
            'headerNavigationTextColor' => 'headerNavigationTextColor',
            'footerColor' => 'footerColor',
            'footerBottomLineBackground' => 'footerBottomLineBackground',
            'footerBottomLineTextColor' => 'footerBottomLineTextColor',
            'buttonPrimaryColor' => 'buttonPrimaryColor',
            'buttonSecondaryColor' => 'buttonSecondaryColor',
        ];

        foreach ($tabColorKey as $color) {
            if ($formData[$color . 'switch'] === false) {
                $formData[$color] = '#0000';
            }
        }

        return $formData;
    }

    /**
     * @param \Symfony\Component\HttpFoundation\File\UploadedFile|null $file
     *
     * @return string|null
     */
    protected function uploadFile(?UploadedFile $file): ?string
    {
        if ($file !== null) {
            $fileSystemName = $this->config->getFileSystemName();
            $filePath = $this->config->getFileSystemConfigByName($fileSystemName)['path'] . $this->generateUniqueFileName($file);
            $fileSystemContentTransfer = new FileSystemContentTransfer();
            $fileSystemContentTransfer->setFileSystemName($fileSystemName);
            $fileSystemContentTransfer->setPath($filePath);
            $fileSystemContentTransfer->setContent($file->getContent());
            $fileSystemContentTransfer->setConfig($this->config->getFileSystemWriterConfig());
            $this->fileSystemService->write($fileSystemContentTransfer);

            return $this->getPublicUrl(
                $filePath,
                $fileSystemName,
            );
        }

        return null;
    }

    /**
     * @param string|null $filename
     *
     * @return void
     */
    protected function deleteFile(?string $filename): void
    {
        if ($filename) {
            $fileSystemName = $this->config->getFileSystemName();
            $fileSystemDeleteTransfer = new FileSystemDeleteTransfer();
            $fileSystemDeleteTransfer->setFileSystemName($fileSystemName);
            $fileSystemDeleteTransfer->setPath($filename);
            $this->fileSystemService
                ->delete($fileSystemDeleteTransfer);
        }
    }

    /**
     * @param string $filePath
     * @param string $fileSystemName
     *
     * @return string
     */
    protected function getPublicUrl(string $filePath, string $fileSystemName): string
    {
        $s3BucketConfig = $this->config->getFileSystemConfigByName($fileSystemName);

        return sprintf(
            'https://%s.s3.%s.amazonaws.com/%s',
            $s3BucketConfig['bucket'],
            $s3BucketConfig['region'],
            $filePath,
        );
    }

    /**
     * @param \Symfony\Component\HttpFoundation\File\UploadedFile $file
     *
     * @return string
     */
    protected function generateUniqueFileName(UploadedFile $file): string
    {
        return pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
            . '_'
            . Uuid::uuid4()->toString()
            . '.'
            . pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION);
    }
}
