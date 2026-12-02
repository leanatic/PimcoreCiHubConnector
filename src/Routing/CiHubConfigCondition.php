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

namespace CIHub\Bundle\SimpleRESTAdapterBundle\Routing;

use CIHub\Bundle\SimpleRESTAdapterBundle\Repository\DataHubConfigurationRepository;
use Pimcore\Bundle\DataHubBundle\Configuration;
use Symfony\Bundle\FrameworkBundle\Routing\Attribute\AsRoutingConditionService;

/**
 * Route condition of the Simple REST endpoints of this bundle (SimpleRestCompatibilityController): they answer only for
 * "ciHub" DataHub configs, so with Pimcore's DataHub Simple REST bundle installed as well, its own configs (e.g. the
 * asset links of its MCP server) reach its endpoints on the same URLs.
 */
#[AsRoutingConditionService(alias: 'ci_hub_config')]
final readonly class CiHubConfigCondition
{
    public const CONFIG_TYPE = 'ciHub';

    public function __construct(private DataHubConfigurationRepository $dataHubConfigurationRepository)
    {
    }

    public function isCiHubConfig(string $config): bool
    {
        $configuration = $this->dataHubConfigurationRepository->findOneByName($config);

        return $configuration instanceof Configuration && self::CONFIG_TYPE === $configuration->getType();
    }
}
