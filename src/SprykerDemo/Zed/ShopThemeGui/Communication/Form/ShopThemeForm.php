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
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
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
                ->addThemeYvesForm($builder)
                ->addThemeBackofficeForm($builder)
                ->addThemeMerchantPortalForm($builder)
                ->addLogoUploadField($builder, $options)
                ->addBackofficeLogoUploadField($builder, $options)
                ->addMPLogoUploadField($builder, $options)
                /*->addHeaderTopBackgroundColorField($builder)
                ->addHeaderTopTextColorField($builder)
                ->addHeaderTopIconColorField($builder)
                ->addHeaderMainBackgroundColorField($builder)
                ->addHeaderMainTextColorField($builder)
                ->addHeaderMainIconColorField($builder)
                ->addHeaderBottomBackgroundColorField($builder)
                ->addHeaderBottomTextColorField($builder)
                ->addHeaderBottomIconColorField($builder)
                ->addFooterNewsletterSectionBackgroundColorField($builder)
                ->addFooterNewsletterSectionTextColorField($builder)
                ->addFooterNewsletterSectionIconColorField($builder)
                ->addFooterLogoSectionBackgroundColorField($builder)
                ->addFooterLogoSectionTextColorField($builder)
                ->addFooterLogoSectionIconColorField($builder)
                ->addFooterNavigationSectionBackgroundColorField($builder)
                ->addFooterNavigationSectionTextColorField($builder)
                ->addFooterNavigationSectionIconColorField($builder)
                ->addFooterCopyrightSectionBackgroundColorField($builder)
                ->addFooterCopyrightSectionTextColorField($builder)
                ->addFooterCopyrightSectionIconColorField($builder)
                ->addPrimaryButtonBackgroundColorField($builder)
                ->addPrimaryButtonTextColorField($builder)
                ->addSecondaryButtonBackgroundColorField($builder)
                ->addSecondaryButtonTextColorField($builder)
                ->addThemeNameField($builder)
                ->addStoreRelationForm($builder)
                ->addBackofficeThemeColorField($builder)
                ->addMerchantPortalThemeColorField($builder)
                ->addMerchantPortalThemeDarkColorField($builder)
                ->addMerchantPortalThemeLightColorField($builder)
                ->addLogoUploadField($builder, $options)
                ->addBackofficeLogoUploadField($builder, $options)
                ->addMPLogoUploadField($builder, $options)*/;

        $builder->addEventSubscriber($this->getFactory()->createThemeFormFileUploadEventSubscriber());
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addThemeYvesForm(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::SHOP_THEME_YVES, ShopThemeYvesColorForm::class, [
            'data_class' => ShopThemeYvesTransfer::class,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA  . '.' . ShopThemeDataTransfer::SHOP_THEME_YVES,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addThemeBackofficeForm(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::SHOP_THEME_BACKOFFICE, ShopThemeBackofficeColorForm::class, [
            'data_class' => ShopThemeBackofficeTransfer::class,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA  . '.' . ShopThemeDataTransfer::SHOP_THEME_BACKOFFICE,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addThemeMerchantPortalForm(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::SHOP_THEME_MERCHANT_PORTAL, ShopThemeMerchantPortalColorForm::class, [
            'data_class' => ShopThemeMerchantPortalTransfer::class,
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA  . '.' . ShopThemeDataTransfer::SHOP_THEME_MERCHANT_PORTAL,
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
                new NotBlank(['message' => 'The name should not be blank']),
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
    protected function addHeaderTopBackgroundColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_TOP_BACKGROUND_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_TOP_BACKGROUND_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_TOP_BACKGROUND_COLOR, ColorType::class, [
            'label' => 'Header top background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_TOP_BACKGROUND_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderTopTextColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_TOP_TEXT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_TOP_TEXT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_TOP_TEXT_COLOR, ColorType::class, [
            'label' => 'Header top text color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_TOP_TEXT_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderTopIconColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_TOP_ICON_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_TOP_ICON_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_TOP_ICON_COLOR, ColorType::class, [
            'label' => 'Header top icon color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_TOP_ICON_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderMainBackgroundColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_MAIN_BACKGROUND_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_MAIN_BACKGROUND_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_MAIN_BACKGROUND_COLOR, ColorType::class, [
            'label' => 'Header main background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_MAIN_BACKGROUND_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderMainTextColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_MAIN_TEXT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_MAIN_TEXT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_MAIN_TEXT_COLOR, ColorType::class, [
            'label' => 'Header main text color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_MAIN_TEXT_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderMainIconColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_MAIN_ICON_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_MAIN_ICON_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_MAIN_ICON_COLOR, ColorType::class, [
            'label' => 'Header main icon color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_MAIN_ICON_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderBottomBackgroundColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_BOTTOM_BACKGROUND_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_BOTTOM_BACKGROUND_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_BOTTOM_BACKGROUND_COLOR, ColorType::class, [
            'label' => 'Header bottom background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_BOTTOM_BACKGROUND_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderBottomTextColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_BOTTOM_TEXT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_BOTTOM_TEXT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_BOTTOM_TEXT_COLOR, ColorType::class, [
            'label' => 'Header bottom text color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_BOTTOM_TEXT_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addHeaderBottomIconColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::HEADER_BOTTOM_ICON_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_BOTTOM_ICON_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::HEADER_BOTTOM_ICON_COLOR, ColorType::class, [
            'label' => 'Header bottom icon color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::HEADER_BOTTOM_ICON_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterNewsletterSectionBackgroundColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_BACKGROUND_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_BACKGROUND_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_BACKGROUND_COLOR, ColorType::class, [
            'label' => 'Footer newsletter section background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_BACKGROUND_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterNewsletterSectionTextColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_TEXT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_TEXT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_TEXT_COLOR, ColorType::class, [
            'label' => 'Footer newsletter section text color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_TEXT_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterNewsletterSectionIconColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_ICON_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_ICON_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_ICON_COLOR, ColorType::class, [
            'label' => 'Footer newsletter section icon color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NEWSLETTER_SECTION_ICON_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterLogoSectionBackgroundColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_LOGO_SECTION_BACKGROUND_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_LOGO_SECTION_BACKGROUND_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_LOGO_SECTION_BACKGROUND_COLOR, ColorType::class, [
            'label' => 'Footer logo section background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_LOGO_SECTION_BACKGROUND_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterLogoSectionTextColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_LOGO_SECTION_TEXT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_LOGO_SECTION_TEXT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_LOGO_SECTION_TEXT_COLOR, ColorType::class, [
            'label' => 'Footer logo section text color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_LOGO_SECTION_TEXT_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterLogoSectionIconColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_LOGO_SECTION_ICON_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_LOGO_SECTION_ICON_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_LOGO_SECTION_ICON_COLOR, ColorType::class, [
            'label' => 'Footer logo section icon color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_LOGO_SECTION_ICON_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterNavigationSectionBackgroundColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_BACKGROUND_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_BACKGROUND_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_BACKGROUND_COLOR, ColorType::class, [
            'label' => 'Footer navigation section background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_BACKGROUND_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterNavigationSectionTextColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_TEXT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_TEXT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_TEXT_COLOR, ColorType::class, [
            'label' => 'Footer navigation section text color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_TEXT_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterNavigationSectionIconColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_ICON_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_ICON_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_ICON_COLOR, ColorType::class, [
            'label' => 'Footer navigation section icon color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_NAVIGATION_SECTION_ICON_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterCopyrightSectionBackgroundColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_BACKGROUND_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_BACKGROUND_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_BACKGROUND_COLOR, ColorType::class, [
            'label' => 'Footer copyright section background color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_BACKGROUND_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterCopyrightSectionTextColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_TEXT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_TEXT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_TEXT_COLOR, ColorType::class, [
            'label' => 'Footer copyright section text color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_TEXT_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addFooterCopyrightSectionIconColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_ICON_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_ICON_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_ICON_COLOR, ColorType::class, [
            'label' => 'Footer copyright section icon color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::FOOTER_COPYRIGHT_SECTION_ICON_COLOR,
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
    protected function addBackofficeThemeColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::BACKOFFICE_THEME_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::BACKOFFICE_THEME_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::BACKOFFICE_THEME_COLOR, ColorType::class, [
            'label' => 'Backoffice theme color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::BACKOFFICE_THEME_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addMerchantPortalThemeColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::MP_THEME_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::MP_THEME_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::MP_THEME_COLOR, ColorType::class, [
            'label' => 'MP theme color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::MP_THEME_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addMerchantPortalThemeDarkColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::MP_THEME_DARK_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::MP_THEME_DARK_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::MP_THEME_DARK_COLOR, ColorType::class, [
            'label' => 'MP theme dark color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::MP_THEME_DARK_COLOR,
        ]);

        return $this;
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addMerchantPortalThemeLightColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeDataTransfer::MP_THEME_LIGHT_COLOR_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::MP_THEME_LIGHT_COLOR_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeDataTransfer::MP_THEME_LIGHT_COLOR, ColorType::class, [
            'label' => 'MP theme light color',
            'property_path' => ShopThemeTransfer::SHOP_THEME_DATA . '.' . ShopThemeDataTransfer::MP_THEME_LIGHT_COLOR,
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
     * @return string
     */
    protected function getAllowedFileTypes(): string
    {
        return implode(', ', array_map(static function ($item) {
            return explode('/', $item)[1];
        }, ShopThemeGuiConfig::LOGO_ALLOWED_MIME_TYPES));
    }
}
