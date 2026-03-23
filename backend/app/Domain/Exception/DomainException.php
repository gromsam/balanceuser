<?php

declare(strict_types=1);

namespace App\Domain\Exception;

use RuntimeException;

/**
 * Domain-layer error (no framework types). Map to HTTP in application or exception handler.
 */
class DomainException extends RuntimeException {}
