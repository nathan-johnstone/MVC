<?php

namespace View;

class ViewHome extends View
{
    //ATTRIBUTS

    //CONSTRUCTEUR

    //GETTER ET SETTER

    //METHODS
    public function display(): void
    {
        ob_start();
?>
        <main>

        <h1>Hello world !</h1>
            
        </main>

<?php
        ob_end_flush();
    }
}
