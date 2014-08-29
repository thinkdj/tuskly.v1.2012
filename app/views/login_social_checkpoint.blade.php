<?/* Checkpoint - For providers without email; this checkpoint asks email from user and tries to associate */

print_r($userProfile);

?>

<h2>Checkpoint</h2>
<p>The provider you signed up with does not share email. Please type your email to complete the sign-in</p>

<form action="{{ action('Login@postCheckpoint') }}" method="POST">
    <input type="email" name="email">
    <input type="submit" value="Proceed">
</form>