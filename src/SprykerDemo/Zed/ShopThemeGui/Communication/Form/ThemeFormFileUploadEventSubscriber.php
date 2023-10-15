<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form;

use Generated\Shared\Transfer\FileTransfer;
use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ThemeFormFileUploadEventSubscriber implements EventSubscriberInterface
{
    /**
     * @return array<string>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::PRE_SUBMIT => 'mapUploadedFiles',
        ];
    }

    /**
     * @param \Symfony\Component\Form\FormEvent $formEvent
     *
     * @return void
     */
    public function mapUploadedFiles(FormEvent $formEvent): void
    {
        $formData = $formEvent->getData();

        /** @var \Generated\Shared\Transfer\ShopThemeTransfer $shopThemeTransfer */
        $shopThemeTransfer = $formEvent->getForm()->getData();

        if ($shopThemeTransfer->getShopThemeData() === null) {
            return;
        }

        if ($formData[ThemeForm::LOGO_UPLOADED_FILE] instanceof UploadedFile && !isset($formData[ShopThemeDataTransfer::DELETE_LOGO])) {
            $shopThemeTransfer->getShopThemeData()->setLogoFile($this->mapUploadedFileToFileTransfer($formData[ThemeForm::LOGO_UPLOADED_FILE]));
        }

        if ($formData[ThemeForm::MP_LOGO_UPLOADED_FILE] instanceof UploadedFile && !isset($formData[ShopThemeDataTransfer::DELETE_MP_LOGO])) {
            $shopThemeTransfer->getShopThemeData()->setMpLogoFile($this->mapUploadedFileToFileTransfer($formData[ThemeForm::MP_LOGO_UPLOADED_FILE]));
        }

        if ($formData[ThemeForm::BACKOFFICE_LOGO_UPLOADED_FILE] instanceof UploadedFile && !isset($formData[ShopThemeDataTransfer::DELETE_BACKOFFICE_LOGO])) {
            $shopThemeTransfer->getShopThemeData()->setBackofficeLogoFile($this->mapUploadedFileToFileTransfer($formData[ThemeForm::BACKOFFICE_LOGO_UPLOADED_FILE]));
        }
    }

    /**
     * @param \Symfony\Component\HttpFoundation\File\UploadedFile $uploadedFile
     *
     * @return \Generated\Shared\Transfer\FileTransfer
     */
    protected function mapUploadedFileToFileTransfer(UploadedFile $uploadedFile): FileTransfer
    {
        return (new FileTransfer())->setFileContent($uploadedFile->getContent())
           ->setFileName($uploadedFile->getClientOriginalName())
           ->setContentType($uploadedFile->getMimeType());
    }
}
