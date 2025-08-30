<?php

namespace Wordpress\ThemeHeadlessMvc\App\Log;

use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Logger;

class WPLogDriver extends Log {
    private Logger $logger;

    public function __construct(AbstractProcessingHandler $handler) {
        $this->logger = new Logger('wp-log');
        $this->logger->pushHandler($handler);
    }

    private function addContext(): array {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3);
        $caller = $trace[2] ?? [];
        return isset($caller['file'], $caller['line'])
            ? [$caller['file'] => $caller['line']]
            : [];
    }

    public function info(string $message): void {
        $this->logger->info($message, $this->addContext());
    }

    public function warning(string $message): void {
        $this->logger->warning($message, $this->addContext());
    }

    public function error(string $message): void {
        $this->logger->error($message, $this->addContext());
    }

    public function success(string $message): void {
        $this->logger->info($message, $this->addContext());
    }
}
