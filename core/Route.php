<?php

namespace Core;

class Route
{
    private $authRequired = false;
    private string $redirectPath = '/login';

    public function __construct(
        private string $method,
        private string $path,
        private array $handler,
    ){}

    public function auth(?string $redirectPath = null)
    {
        $this->authRequired = true;

        if (isset($redirectPath)) {
            $this->setRedirectPath($redirectPath);
        }
    }

    public function getPath(): string { return $this->path; }

    public function getMethod(): string { return $this->method; }

    public function getHandler(): array { return $this->handler; }

    public function getRedirectPath(): string { return $this->redirectPath; }

    public function isAuthRequired(): bool { return $this->authRequired; }

    public function setRedirectPath(string $newRedirectPath) 
    { 
        $this->redirectPath = $newRedirectPath; 
    }


}