<?php

declare(strict_types=1);

namespace App\Support\Traits\Console;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Write Artisan command messages to both the terminal and the application log.
 */
trait LogsCommandMessages
{
    protected bool $logsCommandMessagesInAlert = false;

    /**
     * Write a message to the terminal and log it.
     *
     * @param string                                                            $string
     * @param 'info'|'comment'|'question'|'error'|'warn'|'warning'|'alert'|null $style
     * @param 'v'|'vv'|'vvv'|'quiet'|'normal'|OutputInterface::VERBOSITY_*|null $verbosity
     */
    public function line($string, $style = null, $verbosity = null): void
    {
        parent::line($string, $style, $verbosity);

        if ($this->logsCommandMessagesInAlert || ! $this->shouldLogMessage($verbosity)) {
            return;
        }

        $this->logCommandMessage($string, $style);
    }

    /**
     * Write an alert to the terminal and log it once.
     *
     * @param string                                                            $string
     * @param 'v'|'vv'|'vvv'|'quiet'|'normal'|OutputInterface::VERBOSITY_*|null $verbosity
     */
    public function alert($string, $verbosity = null): void
    {
        $this->logsCommandMessagesInAlert = true;

        try {
            parent::alert($string, $verbosity);
        } finally {
            $this->logsCommandMessagesInAlert = false;
        }

        if ($this->shouldLogMessage($verbosity)) {
            $this->logCommandMessage($string, 'comment');
        }
    }

    /**
     * Determine whether the terminal verbosity allows the message.
     *
     * @param 'v'|'vv'|'vvv'|'quiet'|'normal'|OutputInterface::VERBOSITY_*|null $verbosity
     */
    private function shouldLogMessage($verbosity): bool
    {
        return $this->parseVerbosity($verbosity) <= $this->output->getVerbosity();
    }

    /**
     * Persist a message at the level matching its terminal style.
     *
     * @param string                                                            $string
     * @param 'info'|'comment'|'question'|'error'|'warn'|'warning'|'alert'|null $style
     */
    private function logCommandMessage($string, $style): void
    {
        $message = $this->formatLogMessage($string);

        if ($style === 'error') {
            Log::error($message);
        } elseif (in_array($style, ['warn', 'warning'], true)) {
            Log::warning($message);
        } else {
            Log::info($message);
        }
    }

    /**
     * Format a message as displayed without terminal control sequences.
     *
     * @param string $string
     */
    private function formatLogMessage($string): string
    {
        $formatter = clone $this->output->getFormatter();
        $message = $formatter->format((string) $string);

        return preg_replace('/\\x1B(?:\\[[0-9;:]*m|\\]8;[^;]*;[^\\x1B]*\\x1B\\\\)/', '', $message) ?? $message;
    }
}
