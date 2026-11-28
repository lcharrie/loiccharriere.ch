<?php

namespace App\Enums;

enum ResumeVersion: string
{
    case Classic = 'classic';
    case Dark = 'dark';
    case Light = 'light';

    public function fileName(): string
    {
        return "LOIC-CHARRIERE_resume_{$this->value}.pdf";
    }

    public function path(): string
    {
        return resource_path("resume/{$this->fileName()}");
    }
}
