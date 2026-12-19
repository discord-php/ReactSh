<?php

namespace React\Sh;

use Clue\React\Stdio\Stdio;

if (class_exists('\\Monolog\\Handler\\AbstractProcessingHandler'))
{
    class StdioHandler extends \Monolog\Handler\AbstractProcessingHandler
    {
        private $stdio;

        public function __construct(Stdio $stdio, $level = \Monolog\Logger::DEBUG, bool $bubble = true)
        {
            parent::__construct($level, $bubble);
            $this->stdio = $stdio;
        }

        /**
         * @param array|\Monolog\LogRecord $record Monolog 2 passes an array, Monolog 3 a LogRecord.
         */
        protected function write($record): void
        {
            $this->stdio->write($record['formatted']);
        }
    }
}