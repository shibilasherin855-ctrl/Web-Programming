
<!DOCTYPE html>
<html>
<head><title>Factorial number</title></head>
<body>
<h2>Factorial of a number</h2>
<form method="POST">
Entera Number:
<input type="number" name="num" required>
<input type="submit" name="submit" value="Find Factorial">
</form>
<?php
if(isset($_POST['submit']))
{
 $n=(int)$_POST['num'];
 $fact=1;
 if($n<0)
  {
   echo "Factorial is not defined for negetive numbers.";
  }
  else
  {
   for($i=1;$i<=$n;$i++)
    {
     $fact=$fact*$i;
    }
  echo "Factorial of $n is: $fact";
  }
}
?>
</body>
</html>


