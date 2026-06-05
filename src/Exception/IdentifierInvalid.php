<?php

declare(strict_types=1);

namespace Etel\Identifier\Exception;

use Throwable;

/**
 * Fires when an identifier is invalid in general or in any of it's part.
 */
interface IdentifierInvalid extends Throwable {}
