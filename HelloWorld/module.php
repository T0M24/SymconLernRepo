<?php

class HelloWorld extends IPSModule
{
    public function Create()
    {
        parent::Create();
        // Hier würden später Properties/Variablen registriert
    }

    public function ApplyChanges()
    {
        parent::ApplyChanges();
        $this->LogMessage("Hello World Modul wurde aktualisiert.", KL_MESSAGE);
    }

    public function SayHello()
    {
        $this->LogMessage("Hello World!", KL_MESSAGE);
        return "Hello World!";
    }
}