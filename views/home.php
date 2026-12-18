<h1>Welcome</h1>

<?php if(empty($_SESSION['user_id'])) : ?>

  <a href="/signup">Sign up for an API key</a>
or
  <a href="/login">login</a>

  <php else: ?>

  <a href="/login">login</a>
or
  <a href="/profile">View Profile</a>

<?php endif; ?>
