<?php
declare(strict_types=1);

namespace CasafariSDK\Middlewares;

use \Psr\Http\Message\RequestInterface;

/** Log the method, route and status without reading headers, query strings or bodies. */
class LogMiddleware
{
    public function beforeRequest(RequestInterface $request): RequestInterface
    {
        $uri = $request->getUri()->withUserInfo('')->withQuery('')->withFragment('');
        $this->write('>>> Request: ' . $request->getMethod() . ' ' . $uri);

        return $request;
    }

    public function afterResponse(int $status): void
    {
        $this->write('<<< Response: ' . $status);
    }

    protected function write(string $message): void
    {
        error_log($message);
    }
}
