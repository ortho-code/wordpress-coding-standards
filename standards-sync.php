<?php

declare( strict_types=1 );

use OrthoCode\StandardsSync\Core\Config\SyncConfig;
use OrthoCode\WordPressCodingStandards\WordPress_Package_Standard;

return SyncConfig::create()->withRuleSet( new WordPress_Package_Standard() );
