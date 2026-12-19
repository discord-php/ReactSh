<?php

namespace React\Sh;

use Clue\React\Stdio\Stdio;
use React\EventLoop\Loop;
use React\EventLoop\LoopInterface;
use React\Promise\PromiseInterface;
use Symfony\Component\VarDumper\Cloner\VarCloner;
use Symfony\Component\VarDumper\Dumper\CliDumper;

class Shell
{
    private $cloner;
    private $dumper;
    private $loop;
    private $stdio;
    private $scope = [];

    public function __construct(?LoopInterface $loop = null)
    {
        $this->loop = $loop ?? Loop::get();
        $this->stdio = new Stdio($this->loop);
        $this->cloner = new VarCloner();
        $this->dumper = new CliDumper();
        $this->cloner->setMaxItems(5);

        $this->stdio->setPrompt('>> ');
        $this->stdio->on('data', [$this, 'handleData']);
        $this->stdio->setAutocomplete(function () {
            return [
                'quit',
                'exit',
                'clear',
                'cls',
                'ls',
                'await',
            ];
        });
    }

    public function handleError($errno, $errstr, $errfile, $errline)
    {  
        // supress warnings not in error reporting 
        if (! (error_reporting() & $errno)) return;

        throw new \ErrorException($errstr, 0, $errno, $errfile, $errline);
    }

    public function handleData($line, $first = true)
    {
        $line = rtrim($line);
    
        switch ($line) {
            case 'exit':
            case 'quit':
                $this->stdio->write('Goodbye'.PHP_EOL);
                $this->stdio->end();
                return $this->loop->stop();
            case 'clear':
            case 'cls':
                // ANSI clear screen and cursor home: works on Unix terminals and Windows 10+
                // consoles alike, and goes through the same stdio stream as the prompt.
                $this->stdio->write("\033[2J\033[H");
                return;
            case 'ls':
                foreach (array_keys($this->scope) as $var) {
                    $this->stdio->write('$'.$var.' ');
                }

                $this->stdio->write(PHP_EOL);
                return;
        }
    
        if (empty($line)) return;

        if ($first) {
            $this->stdio->addHistory($line);
        }
        
        $await = false;
        set_error_handler([$this, 'handleError']);

        try {
            if (strpos($line, 'await ') === 0) {
                $await = true;
                $line = substr($line, strlen('await '));

                $promise = $this->evaluate($line);
                restore_error_handler();

                if (! $promise instanceof PromiseInterface) {
                    $this->write($promise);

                    return;
                }

                $promise->then(function ($result) {
                    $this->scope['_'] = $result;
                    $this->write($result);
                }, function ($reason) {
                    $this->stdio->write('Rejected: '.($reason instanceof \Throwable ? get_class($reason).': '.$reason->getMessage() : $this->dump($reason)).PHP_EOL);
                });
            } else {
                $result = $this->evaluate($line);
                restore_error_handler();

                $this->write($result);
            }
        } catch (\Throwable $e) {
            restore_error_handler();

            if (strpos($e->getMessage(), 'unexpected end of file') !== false) {
                $this->handleData(($await ? 'await ' : '').$line.';', false);
            } else {
                $this->stdio->write($e->getMessage().PHP_EOL.$e->getTraceAsString().PHP_EOL);
            }
        }
    }

    /**
     * Evaluates an expression with the shell's variables in scope, and keeps any it assigns.
     */
    private function evaluate(string $line)
    {
        return (function ($__line) {
            $_ = null;

            extract($this->scope);
            eval('$_ = '.$__line);
            $this->scope = get_defined_vars();
            unset($this->scope['__line']);

            return $_;
        })($line);
    }

    private function dump($value): string
    {
        return $this->dumper->dump($this->cloner->cloneVar($value), true);
    }

    private function write($value): void
    {
        $this->stdio->write('=> '.$this->dump($value));
    }

    public function getStdio()
    {
        return $this->stdio;
    }

    public function setScope(array $scope)
    {
        $this->scope = $scope;
    }

    public function run(?array $scope = null)
    {
        $this->setScope($scope ?? $this->scope);
        return $this->loop->run();
    }
}