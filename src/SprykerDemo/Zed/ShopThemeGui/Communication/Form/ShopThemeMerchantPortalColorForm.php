<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form;

use Generated\Shared\Transfer\ShopThemeMerchantPortalTransfer;
use Spryker\Zed\Kernel\Communication\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ShopThemeMerchantPortalColorForm extends AbstractType
{
    /**
     * @var array<string, string>
     */
    protected const COLOR_FIELDS = [
        ShopThemeMerchantPortalTransfer::MP_THEME_COLOR => 'Merchant Portal Theme Color',
        ShopThemeMerchantPortalTransfer::MP_THEME_LIGHT_COLOR => 'Merchant Portal Light Theme Color',
        ShopThemeMerchantPortalTransfer::MP_THEME_DARK_COLOR => 'Merchant Portal Dark Theme Color',
    ];

    /**
     * @param \Symfony\Component\OptionsResolver\OptionsResolver $resolver
     *
     * @return void
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ShopThemeMerchantPortalTransfer::class,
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
        foreach (static::COLOR_FIELDS as $field => $label) {
            $this->addColorField($builder, $field, $label);
        }
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     * @param string $field
     * @param string $label
     *
     * @return $this
     */
    protected function addColorField(FormBuilderInterface $builder, string $field, string $label)
    {
        $builder->add($field, ShopThemeColorForm::class, [
            'required' => false,
            'label' => $label,
        ]);

        return $this;
    }
}
