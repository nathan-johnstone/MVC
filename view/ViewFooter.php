<?php

namespace View;

class ViewFooter
{
    //ATTRIBUTS

    //CONSTRUCTEUR

    //GETTER ET SETTER

    //METHODS
    public function display(): void
    {
        ob_start();
?>
        <footer>

            <hr />

            <p>Made with <b>♡</b> by <a href="https://blazepup.fr" target="_blank">Blaze</a></p>

        </footer>
        </body>

        </html>
<?php
        ob_end_flush();
    }
}
