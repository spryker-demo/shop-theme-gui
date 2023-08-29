<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\ShopThemeGui\Communication\Form;

use Spryker\Zed\Kernel\Communication\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @method \SprykerDemo\Zed\ShopThemeGui\ShopThemeGuiConfig getConfig()
 * @method \SprykerDemo\Zed\ShopThemeGui\Communication\ShopThemeGuiCommunicationFactory getFactory()
 */
class ThemeDeleteConfirmForm extends AbstractType
{
    /**
     * @see \Spryker\Zed\User\Communication\Controller\EditController::deleteAction()
     *
     * @var string
     */
    protected const DELETE_THEME_URL = '/shop-theme-gui/delete';

    /**
     * @var string
     */
    protected const DELETE_METHOD = 'DELETE';

    /**
     * @return string
     */
    public function getBlockPrefix(): string
    {
        return 'delete_confirm_form';
    }

    /**
     * @param \Symfony\Component\Form\FormBuilderInterface $builder
     * @param array<string, mixed> $options
     *
     * @return void
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->setAction(static::DELETE_THEME_URL);
        $builder->setMethod(static::DELETE_METHOD);
    }

    /**
     * @param \Symfony\Component\OptionsResolver\OptionsResolver $resolver
     *
     * @return void
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'attr' => [
                'class' => 'form-inline',
            ],
        ]);
    }
}
