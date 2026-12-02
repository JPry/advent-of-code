<?php

declare(strict_types=1);

use Tempest\Discovery\DiscoveryConfig;

// Solutions are loaded on demand, and some old ones fatal when autoloaded during discovery.
return new DiscoveryConfig()
	->skipUsing(static fn (string $input): bool => (bool) preg_match('#[/\\\\]src[/\\\\]y\d{4}([/\\\\]|$)#', $input));
