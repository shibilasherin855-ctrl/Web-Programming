<!DOCTYPE html>
<html>
<body>
<h2> Odd or Even</h2>
<form method="get" action="">
Enter a number:
<input type="number" name="num" required>
<input type="submit" name="submit"  value="Check">
</form>

<?php
if(isset($_GET['submit']))
{
	$num = $_GET['num'];
	if($num % 2 == 0)
	{
		echo" $num The number is Even";
	}
	else
	{
		echo" $num The number is odd";
	}
}
?>
</body>
</html>

