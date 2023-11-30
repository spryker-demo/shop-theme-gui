<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form;

use Generated\Shared\Transfer\ShopThemeYvesTransfer;
use Spryker\Zed\Kernel\Communication\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ShopThemeYvesColorForm extends AbstractType
{
    /**
     * @var array<string, string>
     */
    protected const MAIN_COLOR_MAP = [
        ShopThemeYvesTransfer::THEME_MAIN_COLOR => 'Theme Main Color',
        ShopThemeYvesTransfer::THEME_MAIN_COLOR_LIGHTER => 'Theme Main Color Lighter',
        ShopThemeYvesTransfer::THEME_MAIN_COLOR_DARKER => 'Theme Main Color Darker',
        ShopThemeYvesTransfer::THEME_ALT_COLOR => 'Theme Alternative Color',
    ];

    /**
     * @var array<string, string>
     */
    protected const HEADER_COLOR_MAP = [
        ShopThemeYvesTransfer::HEADER_TOP_BACKGROUND_COLOR => 'Header Top Background Color',
        ShopThemeYvesTransfer::HEADER_TOP_TEXT_COLOR => 'Header Top Text Color',
        ShopThemeYvesTransfer::HEADER_TOP_ICON_COLOR => 'Header Top Icon Color',
        ShopThemeYvesTransfer::HEADER_MAIN_BACKGROUND_COLOR => 'Header Main Background Color',
        ShopThemeYvesTransfer::HEADER_MAIN_TEXT_COLOR => 'Header Main Text Color',
        ShopThemeYvesTransfer::HEADER_MAIN_ICON_COLOR => 'Header Main Icon Color',
        ShopThemeYvesTransfer::HEADER_BOTTOM_BACKGROUND_COLOR => 'Header Bottom Background Color',
        ShopThemeYvesTransfer::HEADER_BOTTOM_TEXT_COLOR => 'Header Bottom Text Color',
        ShopThemeYvesTransfer::HEADER_BOTTOM_ICON_COLOR => 'Header Bottom Icon Color',
    ];

    /**
     * @var array<string, string>
     */
    protected const FOOTER_COLOR_MAP = [
        ShopThemeYvesTransfer::FOOTER_NEWSLETTER_SECTION_BACKGROUND_COLOR => 'Footer Newsletter Section Background Color',
        ShopThemeYvesTransfer::FOOTER_NEWSLETTER_SECTION_TEXT_COLOR => 'Footer Newsletter Section Text Color',
        ShopThemeYvesTransfer::FOOTER_NEWSLETTER_SECTION_ICON_COLOR => 'Footer Newsletter Section Icon Color',
        ShopThemeYvesTransfer::FOOTER_LOGO_SECTION_BACKGROUND_COLOR => 'Footer Logo Section Background Color',
        ShopThemeYvesTransfer::FOOTER_LOGO_SECTION_TEXT_COLOR => 'Footer Logo Section Text Color',
        ShopThemeYvesTransfer::FOOTER_LOGO_SECTION_ICON_COLOR => 'Footer Logo Section Icon Color',
        ShopThemeYvesTransfer::FOOTER_NAVIGATION_SECTION_BACKGROUND_COLOR => 'Footer Navigation Section Background Color',
        ShopThemeYvesTransfer::FOOTER_NAVIGATION_SECTION_TEXT_COLOR => 'Footer Navigation Section Text Color',
        ShopThemeYvesTransfer::FOOTER_NAVIGATION_SECTION_ICON_COLOR => 'Footer Navigation Section Icon Color',
        ShopThemeYvesTransfer::FOOTER_COPYRIGHT_SECTION_BACKGROUND_COLOR => 'Footer Copyright Section Background Color',
        ShopThemeYvesTransfer::FOOTER_COPYRIGHT_SECTION_TEXT_COLOR => 'Footer Copyright Section Text Color',
        ShopThemeYvesTransfer::FOOTER_COPYRIGHT_SECTION_ICON_COLOR => 'Footer Copyright Section Icon Color',

    ];

    /**
     * @var array<string, string>
     */
    protected const BUTTON_COLOR_MAP = [
        ShopThemeYvesTransfer::PRIMARY_BUTTON_BACKGROUND_COLOR => 'Primary Button Background Color',
        ShopThemeYvesTransfer::PRIMARY_BUTTON_TEXT_COLOR => 'Primary Button Text Color',
        ShopThemeYvesTransfer::PRIMARY_BUTTON_ICON_COLOR => 'Primary Button Icon Color',
        ShopThemeYvesTransfer::PRIMARY_BUTTON_HOVER_BACKGROUND_COLOR => 'Primary Button Hover Background Color',
        ShopThemeYvesTransfer::PRIMARY_BUTTON_HOVER_TEXT_COLOR => 'Primary Button Hover Text Color',
        ShopThemeYvesTransfer::PRIMARY_BUTTON_HOVER_ICON_COLOR => 'Primary Button Hover Icon Color',

        ShopThemeYvesTransfer::ALTERNATIVE_BUTTON_BACKGROUND_COLOR => 'Alternative Button Background Color',
        ShopThemeYvesTransfer::ALTERNATIVE_BUTTON_TEXT_COLOR => 'Alternative Button Text Color',
        ShopThemeYvesTransfer::ALTERNATIVE_BUTTON_ICON_COLOR => 'Alternative Button Icon Color',
        ShopThemeYvesTransfer::ALTERNATIVE_BUTTON_HOVER_BACKGROUND_COLOR => 'Alternative Button Hover Background Color',
        ShopThemeYvesTransfer::ALTERNATIVE_BUTTON_HOVER_TEXT_COLOR => 'Alternative Button Hover Text Color',
        ShopThemeYvesTransfer::ALTERNATIVE_BUTTON_HOVER_ICON_COLOR => 'Alternative Button Hover Icon Color',
    ];

    /**
     * @var array<string, string>
     */
    protected const NOTIFICATION_COLOR_MAP = [
        ShopThemeYvesTransfer::NOTIFICATION_SUCCESS_BACKGROUND_COLOR => 'Notification Success Background Color',
        ShopThemeYvesTransfer::NOTIFICATION_SUCCESS_TEXT_COLOR => 'Notification Success Text Color',
        ShopThemeYvesTransfer::NOTIFICATION_SUCCESS_ICON_COLOR => 'Notification Success Icon Color',
        ShopThemeYvesTransfer::NOTIFICATION_WARNING_BACKGROUND_COLOR => 'Notification Warning Background Color',
        ShopThemeYvesTransfer::NOTIFICATION_WARNING_TEXT_COLOR => 'Notification Warning Text Color',
        ShopThemeYvesTransfer::NOTIFICATION_WARNING_ICON_COLOR => 'Notification Warning Icon Color',
        ShopThemeYvesTransfer::NOTIFICATION_ALERT_BACKGROUND_COLOR => 'Notification Alert Background Color',
        ShopThemeYvesTransfer::NOTIFICATION_ALERT_TEXT_COLOR => 'Notification Alert Text Color',
        ShopThemeYvesTransfer::NOTIFICATION_ALERT_ICON_COLOR => 'Notification Alert Icon Color',
    ];

    /**
     * @param \Symfony\Component\OptionsResolver\OptionsResolver $resolver
     *
     * @return void
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ShopThemeYvesTransfer::class,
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
        foreach (static::MAIN_COLOR_MAP as $field => $label) {
            $this->addColorField($builder, $field, $label, 'main_colors');
        }

        foreach (static::HEADER_COLOR_MAP as $field => $label) {
            $this->addColorField($builder, $field, $label, 'header_colors');
        }

        foreach (static::FOOTER_COLOR_MAP as $field => $label) {
            $this->addColorField($builder, $field, $label, 'footer_colors');
        }

        foreach (static::BUTTON_COLOR_MAP as $field => $label) {
            $this->addColorField($builder, $field, $label, 'button_colors');
        }

        foreach (static::NOTIFICATION_COLOR_MAP as $field => $label) {
            $this->addColorField($builder, $field, $label, 'notification_colors');
        }
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     * @param string $field
     * @param string $label
     * @param string $blockPrefix
     *
     * @return $this
     */
    protected function addColorField(FormBuilderInterface $builder, string $field, string $label, string $blockPrefix)
    {
        $builder->add($field, ShopThemeColorForm::class, [
            'block_prefix' => $blockPrefix,
            'required' => false,
            'label' => $label,
        ]);

        return $this;
    }
}
