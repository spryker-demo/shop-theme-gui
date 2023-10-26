<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form;

use Generated\Shared\Transfer\ShopThemeColorTransfer;
use Spryker\Zed\Kernel\Communication\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ShopThemeColorForm extends AbstractType
{
    /**
     * @param \Symfony\Component\OptionsResolver\OptionsResolver $resolver
     *
     * @return void
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ShopThemeColorTransfer::class,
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
        $this->addColorField($builder);
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addColorField(FormBuilderInterface $builder)
    {
        $builder->add(ShopThemeColorTransfer::IS_ENABLED, CheckboxType::class, [
            'label' => 'Active',
            'property_path' => ShopThemeColorTransfer::IS_ENABLED,
            'required' => false,
        ]);
        $builder->add(ShopThemeColorTransfer::COLOR, ColorType::class, [
            'label' => 'Header top background color',
            'property_path' => ShopThemeColorTransfer::COLOR,
        ]);

        return $this;
    }
}
