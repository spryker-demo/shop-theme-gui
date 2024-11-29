<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form;

use Generated\Shared\Transfer\ShopThemeBackofficeTransfer;
use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Generated\Shared\Transfer\ShopThemeMerchantPortalTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use Generated\Shared\Transfer\ShopThemeYvesTransfer;
use Spryker\Zed\Kernel\Communication\Form\AbstractType;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 * @method \SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig getConfig()
 */
class ShopThemeForm extends AbstractType
{
    /**
     * @var string
     */
    public const LOGO_UPLOADED_FILE = 'logoUploadedFile';

    /**
     * @var string
     */
    public const BACKOFFICE_LOGO_UPLOADED_FILE = 'backofficeLogoUploadedFile';

    /**
     * @var string
     */
    public const MP_LOGO_UPLOADED_FILE = 'mpLogoUploadedFile';

    /**
     * @string
     *
     * @var string
     */
    protected const FORM_FILE_CONSTRAINT = 'shop-themes.form.file_constraint';

    /**
     * @param \Symfony\Component\OptionsResolver\OptionsResolver $resolver
     *
     * @return void
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ShopThemeTransfer::class,
            'allow_extra_fields' => true,
        ]);
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     * @param array<string> $options
     *
     * @return void
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
            $this->addThemeNameField($builder)
                ->addStoreRelationForm($builder)
                ->addShopThemeYvesColorForm($builder)
                ->addShopThemeBackofficeColorForm($builder)
                ->addShopThemeMerchantPortalColorForm($builder)
                ->addLogoUploadField($builder, $options)
                ->addBackofficeLogoUploadField($builder, $options)
                ->addMPLogoUploadField($builder, $options)
                ->addYvesCssField($builder);

        $builder->addEventSubscriber($this->getFactory()->createThemeFormFileUploadEventSubscriber());
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addShopThemeYvesColorForm(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::SHOP_THEME_YVES, ShopThemeYvesColorForm::class, [
            'data_class' => ShopThemeYvesTransfer::class,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::SHOP_THEME_YVES,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addShopThemeBackofficeColorForm(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::SHOP_THEME_BACKOFFICE, ShopThemeBackofficeColorForm::class, [
            'data_class' => ShopThemeBackofficeTransfer::class,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::SHOP_THEME_BACKOFFICE,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addShopThemeMerchantPortalColorForm(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::SHOP_THEME_MERCHANT_PORTAL, ShopThemeMerchantPortalColorForm::class, [
            'data_class' => ShopThemeMerchantPortalTransfer::class,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::SHOP_THEME_MERCHANT_PORTAL,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addThemeNameField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeTransfer::NAME, TextType::class, [
            'label' => 'Name',
            'required' => true,
            'constraints' => [
                new NotBlank(['message' => 'shop-themes.error.blank_name']),
                new Length(['max' => 255]),
                $this->getFactory()->createUniqueShopThemeNameConstraint(),
            ],
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addStoreRelationForm(FormBuilderInterface $builder)
    {
        $builder->add(
            ShopThemeTransfer::STORE_RELATION,
            $this->getFactory()->getStoreRelationFormTypePlugin()->getType(),
            [
                'label' => false,
                'required' => true,
                'constraints' => [
                    $this->getFactory()->createValidStoreRelationConstraint(),
                    $this->getFactory()->createRequiredStoresConstraint(),
                ],
            ],
        );

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     * @param array<string, mixed> $options
     *
     * @return $this
     */
    protected function addLogoUploadField(FormBuilderInterface $builder, array $options)
    {
        $builder->add(static::LOGO_UPLOADED_FILE, FileType::class, [
            'label' => false,
            'required' => false,
            'help' => $this->getFactory()->getTranslatorFacade()->trans(static::FORM_FILE_CONSTRAINT, [
                'fileTypes' => $this->getAllowedFileTypes(),
                'maxSize' => ShopThemeGuiConfig::LOGO_MAX_IMAGE_SIZE,
                'width' => '230',
                'height' => '69',
            ]),
            'data_class' => null,
            'attr' => [
                'accept' => implode(', ', ShopThemeGuiConfig::LOGO_ALLOWED_MIME_TYPES),
            ],
            'mapped' => false,
            'constraints' => [
                new File([
                    'mimeTypes' => ShopThemeGuiConfig::LOGO_ALLOWED_MIME_TYPES,
                    'maxSize' => ShopThemeGuiConfig::LOGO_MAX_IMAGE_SIZE,
                ]),
            ],
        ]);

        $builder->add(ShopThemeDataTransfer::LOGO_URL, HiddenType::class, [
            'required' => false,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::LOGO_URL,
        ]);

        $builder->add(ShopThemeDataTransfer::DELETE_LOGO, CheckboxType::class, [
            'label' => 'RESTORE DEFAULT LOGO',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::DELETE_LOGO,
            'required' => false,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     * @param array<string, mixed> $options
     *
     * @return $this
     */
    protected function addBackofficeLogoUploadField(FormBuilderInterface $builder, array $options)
    {
        $builder->add(static::BACKOFFICE_LOGO_UPLOADED_FILE, FileType::class, [
            'label' => false,
            'required' => false,
            'help' => $this->getFactory()->getTranslatorFacade()->trans(static::FORM_FILE_CONSTRAINT, [
                'fileTypes' => $this->getAllowedFileTypes(),
                'maxSize' => ShopThemeGuiConfig::LOGO_MAX_IMAGE_SIZE,
                'width' => '290',
                'height' => '77',
            ]),
            'data_class' => null,
            'mapped' => false,
            'attr' => [
                'accept' => implode(', ', ShopThemeGuiConfig::LOGO_ALLOWED_MIME_TYPES),
            ],
            'constraints' => [
                new File([
                    'mimeTypes' => ShopThemeGuiConfig::LOGO_ALLOWED_MIME_TYPES,
                    'maxSize' => ShopThemeGuiConfig::LOGO_MAX_IMAGE_SIZE,
                ]),
            ],
        ]);

        $builder->add(ShopThemeDataTransfer::BACKOFFICE_LOGO_URL, HiddenType::class, [
            'required' => false,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::BACKOFFICE_LOGO_URL,
        ]);

        $builder->add(ShopThemeDataTransfer::DELETE_BACKOFFICE_LOGO, CheckboxType::class, [
            'label' => 'RESTORE DEFAULT LOGO',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::DELETE_BACKOFFICE_LOGO,
            'required' => false,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     * @param array<string, mixed> $options
     *
     * @return $this
     */
    protected function addMPLogoUploadField(FormBuilderInterface $builder, array $options)
    {
        $builder->add(static::MP_LOGO_UPLOADED_FILE, FileType::class, [
            'label' => false,
            'required' => false,
            'help' => $this->getFactory()->getTranslatorFacade()->trans(static::FORM_FILE_CONSTRAINT, [
                'fileTypes' => $this->getAllowedFileTypes(),
                'maxSize' => ShopThemeGuiConfig::LOGO_MAX_IMAGE_SIZE,
                'width' => '200',
                'height' => '72',
            ]),
            'data_class' => null,
            'mapped' => false,
            'attr' => [
                'accept' => implode(', ', ShopThemeGuiConfig::LOGO_ALLOWED_MIME_TYPES),
            ],
            'constraints' => [
                new File([
                    'mimeTypes' => ShopThemeGuiConfig::LOGO_ALLOWED_MIME_TYPES,
                    'maxSize' => ShopThemeGuiConfig::LOGO_MAX_IMAGE_SIZE,
                ]),
            ],
        ]);

        $builder->add(ShopThemeDataTransfer::MP_LOGO_URL, HiddenType::class, [
            'required' => false,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::MP_LOGO_URL,
        ]);

        $builder->add(ShopThemeDataTransfer::DELETE_MP_LOGO, CheckboxType::class, [
            'label' => 'RESTORE DEFAULT LOGO',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::DELETE_MP_LOGO,
            'required' => false,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addYvesCssField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeYvesTransfer::CSS, TextareaType::class, [
            'label' => 'CSS',
            'required' => false,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' .
                ShopThemeDataTransfer::SHOP_THEME_YVES . '.' .
                ShopThemeYvesTransfer::CSS,
        ]);

        return $this;
    }

    /**
     * @return string
     */
    protected function getAllowedFileTypes(): string
    {
        return implode(', ', array_map(static function ($item) {
            return explode('/', $item)[1];
        }, ShopThemeGuiConfig::LOGO_ALLOWED_MIME_TYPES));
    }
}
