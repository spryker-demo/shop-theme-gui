<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form;

use Generated\Shared\Transfer\ShopThemeDataTransfer;
use Generated\Shared\Transfer\ShopThemeTransfer;
use Generated\Shared\Transfer\StoreRelationTransfer;
use Spryker\Zed\Kernel\Communication\Form\AbstractType;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 * @method \SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig getConfig()
 */
class ThemeForm extends AbstractType
{
    public const FIELD_THEME_NAME = ShopThemeGuiConfig::THEME_NAME;

    /**
     * @var array<string>
     */
    public const LOGO_ALLOWED_MIME_TYPES = ['image/gif', 'image/png', 'image/jpeg', 'image/bmp', 'image/webp'];

    /**
     * @var string
     */
    public const LOGO_MAX_IMAGE_SIZE = '10M';

    /**
     * @var string
     */
    protected const ERROR_MESSAGE_BLANK_NAME = 'shop-themes.error.blank_name';

    /**
     * @var string
     */
    protected const ERROR_MESSAGE_STORE_ALREADY_USED_IN_ACTIVE_THEME = 'shop-themes.error.store_already_used_in_active_theme';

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
            $this
                ->addThemeNameField($builder)
                ->addStoreRelationForm($builder)
                ->addHeaderColorField($builder)
                ->addHeaderTopbarColorField($builder)
                ->addHeaderNavigationBackgroundField($builder)
                ->addHeaderNavigationTextColorField($builder)
                ->addFooterColorField($builder)
                ->addFooterBottomlineBackgroundField($builder)
                ->addFooterBottomlineTextColorField($builder)
                ->addButtonPrimaryColorField($builder)
                ->addButtonSecondaryColorField($builder)
                ->addLogoUploadField($builder, $options)
                ->addBackofficeLogoUploadField($builder, $options)
                ->addMPLogoUploadField($builder, $options);

        $builder->addEventSubscriber($this->getFactory()->createThemeFormFileUploadEventSubscriber());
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
                new NotBlank(['message' => 'The name should not be blank']),
                new Length(['max' => 255]),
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
                    new Callback([
                        'callback' => function (StoreRelationTransfer $storeRelation, ExecutionContextInterface $context): void {
                            if (!count($storeRelation->getIdStores())) {
                                $context->buildViolation(static::ERROR_MESSAGE_BLANK_NAME)
                                    ->atPath('id_stores')
                                    ->addViolation();
                            }
                        },
                    ]),
                    new Callback([
                        'callback' => function ($storeRelation, ExecutionContextInterface $context): void {
                            $rootForm = $context->getRoot();
                            $data = $rootForm->getData();
                            $shopThemeId = $data['id_shop_theme'] ?? null;
                            if ($shopThemeId) {
                                $isStoreRelationValid = $this->getFactory()
                                    ->getShopThemeFacade()
                                    ->validateStoreRelationForShopThemeByShopThemeId($shopThemeId, $storeRelation);

                                if (!$isStoreRelationValid) {
                                    $context->buildViolation(static::ERROR_MESSAGE_STORE_ALREADY_USED_IN_ACTIVE_THEME)
                                        ->atPath('id_stores')
                                        ->addViolation();
                                }
                            }
                        },
                    ]),
                ],
            ],
        );

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_COLOR, ColorType::class, [
            'label' => 'Header background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderTopbarColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_TOPBAR_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_TOPBAR_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_TOPBAR_COLOR, ColorType::class, [
            'label' => 'Header topbar background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_TOPBAR_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderNavigationBackgroundField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_NAVIGATION_BACKGROUND_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_NAVIGATION_BACKGROUND_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_NAVIGATION_BACKGROUND, ColorType::class, [
            'label' => 'Header navigation background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_NAVIGATION_BACKGROUND,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderNavigationTextColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_NAVIGATION_TEXT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_NAVIGATION_TEXT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_NAVIGATION_TEXT_COLOR, ColorType::class, [
            'label' => 'Header navigation text color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_NAVIGATION_TEXT_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_COLOR, ColorType::class, [
            'label' => 'Footer background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterBottomlineBackgroundField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_BOTTOM_LINE_BACKGROUND_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_BOTTOM_LINE_BACKGROUND_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_BOTTOM_LINE_BACKGROUND, ColorType::class, [
            'label' => 'Footer copyright section background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_BOTTOM_LINE_BACKGROUND,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterBottomlineTextColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_BOTTOM_LINE_TEXT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_BOTTOM_LINE_TEXT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_BOTTOM_LINE_TEXT_COLOR, ColorType::class, [
            'label' => 'Footer copyright section text color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_BOTTOM_LINE_TEXT_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addButtonPrimaryColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::BUTTON_PRIMARY_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::BUTTON_PRIMARY_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::BUTTON_PRIMARY_COLOR, ColorType::class, [
            'label' => 'Button primary background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::BUTTON_PRIMARY_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addButtonSecondaryColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::BUTTON_SECONDARY_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::BUTTON_SECONDARY_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::BUTTON_SECONDARY_COLOR, ColorType::class, [
            'label' => 'Button secondary color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::BUTTON_SECONDARY_COLOR,
        ]);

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
            'help' => $options['data']['logoUrl'] ?? '',
            'data_class' => null,
            'attr' => [
                'accept' => implode(', ', static::LOGO_ALLOWED_MIME_TYPES),
            ],
            'mapped' => false,
            'constraints' => [
                new File([
                    'mimeTypes' => static::LOGO_ALLOWED_MIME_TYPES,
                    'maxSize' => static::LOGO_MAX_IMAGE_SIZE,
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
            'help' => $options['data']['backofficeLogoUrl'] ?? '',
            'data_class' => null,
            'mapped' => false,
            'attr' => [
                'accept' => implode(', ', static::LOGO_ALLOWED_MIME_TYPES),
            ],
            'constraints' => [
                new File([
                    'mimeTypes' => static::LOGO_ALLOWED_MIME_TYPES,
                    'maxSize' => static::LOGO_MAX_IMAGE_SIZE,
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
            'help' => $options['data']['mpLogoUrl'] ?? '',
            'data_class' => null,
            'mapped' => false,
            'attr' => [
                'accept' => implode(', ', static::LOGO_ALLOWED_MIME_TYPES),
            ],
            'constraints' => [
                new File([
                    'mimeTypes' => static::LOGO_ALLOWED_MIME_TYPES,
                    'maxSize' => static::LOGO_MAX_IMAGE_SIZE,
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
}
