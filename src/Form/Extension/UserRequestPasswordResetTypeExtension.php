<?php

/*
 * This file is part of the atriadev/sylius-spam-protection-plugin package.
 *
 * (c) Atriadev <contact@kemp.fr>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Atriadev\SyliusSpamProtectionPlugin\Form\Extension;

use FlorentinGarnier\SpamProtectionBundle\Form\SpamProtectionType;
use Sylius\Bundle\UserBundle\Form\Type\UserRequestPasswordResetType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;

final class UserRequestPasswordResetTypeExtension extends AbstractTypeExtension
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('spam_protection', SpamProtectionType::class, ['protection_scope' => 'password_reset']);
    }

    public static function getExtendedTypes(): iterable
    {
        return [UserRequestPasswordResetType::class];
    }
}
