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

        <h1>This is a heading1</h1>
        <h2>This is a heading2</h2>
        <h3>This is a heading3</h3>
        <h4>This is a heading4</h4>
        <h5>This is a heading5</h5>
        <h6>This is a heading6</h6>
        <p class="justify">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste officia nobis et deserunt quia voluptatibus! Laborum illo beatae officiis pariatur distinctio expedita natus sequi rem nisi ducimus esse libero, ad reprehenderit maiores. Culpa reiciendis accusamus, a obcaecati doloremque ex velit in enim excepturi architecto ad nemo aliquam vel sed tempora earum quaerat cumque facilis. Suscipit magnam aliquid sint neque dignissimos distinctio ratione, asperiores veritatis vel alias similique enim, dolore, dolor consequatur nihil inventore dolorum iste ad deserunt doloribus! Unde vel voluptatem repudiandae, quidem mollitia reprehenderit saepe sequi possimus, placeat tempora minima doloribus quae quia aliquam magnam aut non inventore dolores.</p>

        <ul>
            <li>List item 1</li>
            <li>List item 2</li>
            <li>List item 3</li>
        </ul>

        <ol>
            <li>List item 1</li>
            <li>List item 2</li>
            <li>List item 3</li>
        </ol>

        <form action="" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">Submit</button>
        </form>

<table>
    <thead>
        <tr>
            <th>Header 1</th>
            <th>Header 2</th>
            <th>Header 3</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Data 1</td>
            <td>Data 2</td>
            <td>Data 3</td>
        </tr>
        <tr>
            <td>Data 4</td>
            <td>Data 5</td>
            <td>Data 6</td>
        </tr>
    </tbody>
</table>

        </main>

<?php
        ob_end_flush();
    }
}
