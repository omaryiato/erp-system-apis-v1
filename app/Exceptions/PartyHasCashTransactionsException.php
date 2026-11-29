<?php

declare(strict_types=1);

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class PartyHasCashTransactionsException extends ConflictHttpException {}
