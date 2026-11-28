<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<BODY bgcolor="#CCCCCC">
<?php
/*
							FUNCTIONS
*/
function FileItemize ($path)
{
	$current_directory=getcwd();
	if ($path=='') $path='./';
	chdir(realpath($path));
	$directory = dir('./');
	$array = array();
	while ($file = $directory->read()) {
		if (is_file($file)) $array[] = $file;
	}
	$directory->close();
	chdir($current_directory);
return $array;
}
// list_array($array) echos a table wich shows the values and the values as pictures  of the $array
function list_array_pictures($array){
	echo '<div align="center"><table border="1">';
	$key_array=array_keys($array);
	foreach ($key_array as $key){
		echo '<tr><td>'.$array[$key].'</td><td><div align="center"><img src="'.$array[$key].'"></div></td></tr>';
	}
	echo '</table></div>';
}
/*
							END FUNCTIONS
*/
$array=FileItemize ('./');
list_array_pictures($array);
?>
</body>
</html>
