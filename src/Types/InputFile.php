<?php

namespace TelegramBot\Types;

class InputFile
{
    private $filename;

    function __construct($filename)
    {
        $this->filename = $filename;
    }

    public function getFilename()
    {
        return $this->filename;
    }
}