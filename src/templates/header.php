<h1 class="title">
	<a href="/">
                Camagru
        </a>
</h1>

<div class="personal-buttons">
	<?php if (isset($_SESSION["logged"]) && $_SESSION["logged"] == true) : ?> 
		<a href="/profile/<?php echo $_SESSION["id"]; ?>">Profile</a>
		<a href="/auth/logout">Log out</a>
	<?php else : ?>
		<a href="/auth/login">Log in</a>
		<a href="/auth/signin">Sign in</a>
	<?php endif ; ?>
</div>