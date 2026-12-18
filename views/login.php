<h1>login</h1>

<?php if(isset($error)) : ?>
    <p><?=  $error ?></p>
<?php endif ?>

<form action="/login" method="post">
    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($data['name']) ?? ''  ?>"> <br>

    <label for="password">Password</label>
    <input type="password" name="password" id="password"> <br>

    <button>Login</button>
</form>

