<?php

namespace View;

class View
{
    //ATTRIBUTS
    private ViewHeader $viewHeader;
    private ViewFooter $viewFooter;
    private string $title;

    //CONSTRUCTEUR
    public function __construct(string $title)
    {
        $this->viewHeader = new ViewHeader($title);
        $this->viewFooter = new ViewFooter();
        $this->title = $title;
    }

    //GETTER ET SETTER
    public function getHeader(): ViewHeader
    {
        return $this->viewHeader;
    }

    public function getFooter(): ViewFooter
    {
        return $this->viewFooter;
    }

    //METHODS
    public function display(): void
    {
        ob_start();
?>
        <main>
            <h1>Erreur 404 : page non trouveé</h1>
            <a href="<?= $_ENV['home'] ?>">Retourner à l'accueil</a>
        </main>
<?php
        ob_end_flush();
    }

    public function displayAll(): void
    {
        $this->viewHeader->display();
        $this->display();
        $this->viewFooter->display();
    }
}
