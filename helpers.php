<?php

use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

if (! function_exists('ok')) {
    function ok(array $data = [], int $statusCode = Response::HTTP_OK, string $message = ''): JsonResponse
    {
        if (empty($message)) {
            $message = Response::$statusTexts[$statusCode];
        }

        if (empty($data)) {
            $data['message'] = $message;
        }

        return new JsonResponse($data, $statusCode);
    }
}

if (! function_exists('err')) {
    function err(
        array $data = [],
        string $message = '',
        int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR,
        ?string $code = null,
        array $headers = [],
    ): JsonResponse {
        if (empty($message)) {
            $message = Response::$statusTexts[$statusCode];
        }

        if (empty($data)) {
            $data['error'] = $message;
        }

        $response = [
            'message' => $message,
            'errors' => $data,
        ];

        return new JsonResponse($response, $statusCode, $headers);
    }
}

if (! function_exists('array_keys_to_snake_case')) {
    function array_keys_to_snake_case(array $array): array
    {
        return collect($array)->mapWithKeys(function ($value, $key) {
            return [Str::snake($key) => is_array($value) ? array_keys_to_snake_case($value) : $value];
        })->toArray();
    }
}

function log2file($name, $arr = false, $isUpdate = false)
{
    if (App::environment() != 'local' && App::environment() != 'dev') {
        return false;
    }
    try {
        if ($arr == false) {
            $arr = rand(99, 9999);
        }

        ob_start();
        print_r($arr);
        $filePath = storage_path('logs/' . $name . '.txt');
        if ($isUpdate) {
            $log = ob_get_contents();
            $log2 = '';
            if (file_exists($filePath)) {
                $log2 = file_get_contents($filePath);
            }
            $log2 = $log . PHP_EOL . '--------------' . PHP_EOL . $log2;
            file_put_contents($filePath, $log2);
        } else {
            file_put_contents($filePath, ob_get_contents());
        }
        ob_clean();
    } catch (\Throwable $e) {
    }
}
