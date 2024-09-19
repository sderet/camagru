<h1 class="title">
	<a href="/">
                Camagru
        </a>
</h1>

<?php if (isset($_SESSION["logged"]) && $_SESSION["logged"] == true) : ?> 
	<form action="/auth/logout" method="post">
		<input type="submit" value="Logout"/>
	</form>
<?php endif ; ?>