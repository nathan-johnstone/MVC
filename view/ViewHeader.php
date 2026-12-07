<?php

namespace View;

class ViewHeader
{
    //ATTRIBUTS
    private string $title;

    //CONSTRUCTOR
    public function __construct(string $title)
    {
        $this->title = $title;
    }

    //GETTER ET SETTER

    //METHOD
    public function display()
    {
        ob_start();
?>
        <!DOCTYPE html>
        <html lang="fr">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= $this->title ?> - MCV</title>
            <link rel="apple-touch-icon" href="/apple-touch-icon.png">
            <link rel="icon" href="/favicon.ico">
            <link rel="stylesheet" href="/css/style.css">
            <script src="/js/script.js" defer></script>
        </head>

        <body>
            <header>

            </header>
    <?php
        ob_end_flush();
    }
}
