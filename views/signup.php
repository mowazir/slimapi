<h1>Signup</h1>

<?php if (isset($errors)) : ?>
 
    <ul>
        <?php foreach($errors as $field) : ?>
            <?php foreach ($field as $error) : ?>
                <li> <?=  $error ?> </li>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </ul>

<?php endif; ?>

<form action="/signup" method="post">
    <label for="name">Name</label>
    <input type="text" name="name" id="name"  value="<?= htmlspecialchars($data['name']) ?? ''  ?>"> <br>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($data['name']) ?? ''  ?>"> <br>

    <label for="password">Password</label>
    <input type="password" name="password" id="password"> <br>

    <label for="pass_confirm">Repeat password</label>
    <input type="password" name="pass_confirm" id="pass_confirm"> <br>

    <button>Sign up</button>
</form>

