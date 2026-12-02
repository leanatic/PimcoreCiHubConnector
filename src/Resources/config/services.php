<?php

/**
 * This source file is subject to the GNU General Public License version 3 (GPLv3)
 * For the full copyright and license information, please view the LICENSE.md and gpl-3.0.txt
 * files that are distributed with this source code.
 *
 * @license    https://choosealicense.com/licenses/gpl-3.0/ GNU General Public License v3.0
 * @copyright  Copyright (c) 2023 Brand Oriented sp. z o.o. (https://brandoriented.pl)
 * @copyright  Copyright (c) 2021 CI HUB GmbH (https://ci-hub.com)
 */
declare(strict_types=1);

use CIHub\Bundle\SimpleRESTAdapterBundle\Command\RebuildIndexCommand;
use CIHub\Bundle\SimpleRESTAdapterBundle\Installer;
use CIHub\Bundle\SimpleRESTAdapterBundle\Routing\CiHubConfigCondition;
use CIHub\Bundle\SimpleRESTAdapterBundle\Services\ClassFieldProvider;
use CIHub\Bundle\SimpleRESTAdapterBundle\Webpack\WebpackEntryPointProvider;
use Pimcore\Bundle\StudioUiBundle\Webpack\WebpackEntryPointProviderInterface;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\expr;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->import(__DIR__.'/services/*.php');

    $services = $containerConfigurator->services();

    $services->defaults()
        ->autowire()
        ->autoconfigure();

    $services->load('CIHub\Bundle\SimpleRESTAdapterBundle\Controller\\', __DIR__.'/../../Controller')
        ->tag('controller.service_arguments');

    $services->load('CIHub\Bundle\SimpleRESTAdapterBundle\Command\\', __DIR__.'/../../Command')
        ->tag('console.command');

    $services->set(ClassFieldProvider::class);

    // Route condition of SimpleRestCompatibilityController (autoconfigured by its attribute)
    $services->set(CiHubConfigCondition::class);

    $services->set(Installer::class)
        ->public()
        ->arg('$bundle', expr("service('kernel').getBundle('SimpleRESTAdapterBundle')"));

    // Studio plugin (assets/studio), only with Pimcore Studio installed
    if (interface_exists(WebpackEntryPointProviderInterface::class)) {
        $services->set(WebpackEntryPointProvider::class)
            ->tag('pimcore_studio_ui.webpack_entry_point_provider');
    }
};
