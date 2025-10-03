<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

class NotFoundException extends ActionException
{
    public function __construct(string $message = '', int $code = Response::HTTP_NOT_FOUND)
    {
        parent::__construct($message, $code);

        $this->message = empty($message) ? Response::$statusTexts[$code] : $message;
        $this->code = $code;
    }
}
