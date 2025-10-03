<?php

namespace App\Exceptions;

use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

class ActionException extends RuntimeException
{
    public function __construct(string $message = '', int $code = Response::HTTP_BAD_REQUEST)
    {
        parent::__construct($message, $code);

        $this->message = empty($message) ? 'Bad Request' : $message;
        $this->code = $code;
    }
}
