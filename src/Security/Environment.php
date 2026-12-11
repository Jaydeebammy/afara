<?php
declare(strict_types=1);

namespace Afara\Security;

/**
 * Decides whether the current site may accept Elementor draft edits.
 *
 * Local, development and staging sites allow edits once the other gates pass.
 * Production sites need an explicit opt-in in wp-config.php:
 *
 *     define('AFARA_ALLOW_PRODUCTION_EDITS', true);
 *
 * Edits stay draft-only and create a revision either way.
 */
final class Environment
{
    private const EDITABLE_ENVIRONMENTS = ['local', 'development', 'staging'];

    public static function allowsEdits(): bool
    {
        if (in_array(wp_get_environment_type(), self::EDITABLE_ENVIRONMENTS, true)) {
            return true;
        }
        return self::productionEditsEnabled();
    }

    public static function productionEditsEnabled(): bool
    {
        return defined('AFARA_ALLOW_PRODUCTION_EDITS') && constant('AFARA_ALLOW_PRODUCTION_EDITS') === true;
    }
}
