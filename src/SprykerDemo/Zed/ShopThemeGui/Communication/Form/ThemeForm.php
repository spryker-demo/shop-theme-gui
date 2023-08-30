<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form;

use Generated\Shared\Transfer\StoreRelationTransfer;
use Spryker\Zed\Kernel\Communication\Form\AbstractType;
use SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Constraints\File;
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
     * @var string
     */
    public const FIELD_STORE_RELATION = 'storeRelation';

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_HEADER_COLOR = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_HEADER_COLOR;

    public const FRONTEND_GUI_FIELD_HEADER_TOPBAR_COLOR = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_HEADER_TOPBAR_COLOR;

    public const FRONTEND_GUI_FIELD_HEADER_NAVIGATION_BACKGROUND = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_HEADER_NAVIGATION_BACKGROUND;

    public const FRONTEND_GUI_FIELD_HEADER_NAVIGATION_TEXT_COLOR = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_HEADER_NAVIGATION_TEXT_COLOR;

    public const FRONTEND_GUI_FIELD_FOOTER_COLOR = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_FOOTER_COLOR;

    public const FRONTEND_GUI_FIELD_BUTTON_PRIMARY_COLOR = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_BUTTON_PRIMARY_COLOR;

    public const FRONTEND_GUI_FIELD_BUTTON_SECONDARY_COLOR = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_BUTTON_SECONDARY_COLOR;

    public const FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_BACKGROUND = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_BACKGROUND;

    public const FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_TEXT_COLOR = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_TEXT_COLOR;

    public const FRONTEND_GUI_FIELD_LOGO_FILE = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_LOGO_FILE;

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_LOGO_FILE_DELETE = 'deleteLogo';

    public const FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE;

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE_DELETE = 'deleteBackofficeLogo';

    public const FRONTEND_GUI_FIELD_MP_LOGO_FILE = ShopThemeGuiConfig::FRONTEND_GUI_FIELD_MP_LOGO_FILE;

    /**
     * @var string
     */
    public const FRONTEND_GUI_FIELD_MP_LOGO_FILE_DELETE = 'deleteMPLogo';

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
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addThemeNameField(FormBuilderInterface $builder)
    {
        $builder->add(static::FIELD_THEME_NAME, TextType::class, [
            'label' => 'Name',
            'required' => true,
            'constraints' => [
                new NotBlank(['message' => 'The name should not be blank']),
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
            static::FIELD_STORE_RELATION,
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
        $builder->add(static::FRONTEND_GUI_FIELD_HEADER_COLOR . 'switch', CheckboxType::class, [
            'label' => 'Active',
            'required' => false,
        ]);
        $builder->add(static::FRONTEND_GUI_FIELD_HEADER_COLOR, ColorType::class, [
            'label' => 'Header background color',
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
        $builder->add(static::FRONTEND_GUI_FIELD_HEADER_TOPBAR_COLOR . 'switch', CheckboxType::class, [
            'label' => 'Active',
            'required' => false,
        ]);
        $builder->add(static::FRONTEND_GUI_FIELD_HEADER_TOPBAR_COLOR, ColorType::class, [
            'label' => 'Header topbar background color',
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
        $builder->add(static::FRONTEND_GUI_FIELD_HEADER_NAVIGATION_BACKGROUND . 'switch', CheckboxType::class, [
            'label' => 'Active',
            'required' => false,
        ]);
        $builder->add(static::FRONTEND_GUI_FIELD_HEADER_NAVIGATION_BACKGROUND, ColorType::class, [
            'label' => 'Header navigation background color',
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
        $builder->add(static::FRONTEND_GUI_FIELD_HEADER_NAVIGATION_TEXT_COLOR . 'switch', CheckboxType::class, [
            'label' => 'Active',
            'required' => false,
        ]);
        $builder->add(static::FRONTEND_GUI_FIELD_HEADER_NAVIGATION_TEXT_COLOR, ColorType::class, [
            'label' => 'Header navigation text color',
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
        $builder->add(static::FRONTEND_GUI_FIELD_FOOTER_COLOR . 'switch', CheckboxType::class, [
            'label' => 'Active',
            'required' => false,
        ]);
        $builder->add(static::FRONTEND_GUI_FIELD_FOOTER_COLOR, ColorType::class, [
            'label' => 'Footer background color',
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
        $builder->add(static::FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_BACKGROUND . 'switch', CheckboxType::class, [
            'label' => 'Active',
            'required' => false,
        ]);
        $builder->add(static::FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_BACKGROUND, ColorType::class, [
            'label' => 'Footer copyright section background color',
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
        $builder->add(static::FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_TEXT_COLOR . 'switch', CheckboxType::class, [
            'label' => 'Active',
            'required' => false,
        ]);
        $builder->add(static::FRONTEND_GUI_FIELD_FOOTER_BOTTOM_LINE_TEXT_COLOR, ColorType::class, [
            'label' => 'Footer copyright section text color',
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
        $builder->add(static::FRONTEND_GUI_FIELD_BUTTON_PRIMARY_COLOR . 'switch', CheckboxType::class, [
            'label' => 'Active',
            'required' => false,
        ]);
        $builder->add(static::FRONTEND_GUI_FIELD_BUTTON_PRIMARY_COLOR, ColorType::class, [
            'label' => 'Button primary background color',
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
        $builder->add(static::FRONTEND_GUI_FIELD_BUTTON_SECONDARY_COLOR . 'switch', CheckboxType::class, [
            'label' => 'Active',
            'required' => false,
        ]);
        $builder->add(static::FRONTEND_GUI_FIELD_BUTTON_SECONDARY_COLOR, ColorType::class, [
            'label' => 'Button secondary color',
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
        $builder->add(static::FRONTEND_GUI_FIELD_LOGO_FILE, FileType::class, [
            'label' => false,
            'required' => false,
            'help' => $options['data']['logoUrl'] ?? '',
            'data_class' => null,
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

        $builder->add(static::FRONTEND_GUI_FIELD_LOGO_FILE_DELETE, CheckboxType::class, [
            'label' => 'RESTORE DEFAULT LOGO',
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
        $builder->add(static::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE, FileType::class, [
            'label' => false,
            'required' => false,
            'help' => $options['data']['backofficeLogoUrl'] ?? '',
            'data_class' => null,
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

        $builder->add(static::FRONTEND_GUI_FIELD_BACKOFFICE_LOGO_FILE_DELETE, CheckboxType::class, [
            'label' => 'RESTORE DEFAULT LOGO',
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
        $builder->add(static::FRONTEND_GUI_FIELD_MP_LOGO_FILE, FileType::class, [
            'label' => false,
            'required' => false,
            'help' => $options['data']['mpLogoUrl'] ?? '',
            'data_class' => null,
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

        $builder->add(static::FRONTEND_GUI_FIELD_MP_LOGO_FILE_DELETE, CheckboxType::class, [
            'label' => 'RESTORE DEFAULT LOGO',
            'required' => false,
        ]);

        return $this;
    }
}
