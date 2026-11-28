<?php
//--------------------------------------------------------- DEFINITIONS: GLOBAL CONSTANTS ---------------------------------------------------------------
define("dir_include","../include/");// dir has to exist
define("dir_graphics",dir_include."graphics/");// dir has to exist
define("dir_css",dir_include."css/");// dir has to exist
define("my_url","http://".$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF']);// the full url of this script
define("my_filename",basename(my_url));// the filename (containing extension) of this script w/o any path
//define("my_parameters",$_SERVER['QUERY_STRING']);// GET-Parameter (ohne ?) die beim Aufruf benutzt wurden
if ($_SERVER['QUERY_STRING']=='') define("my_parameters",'');
else define("my_parameters",'?'.str_replace ('&','&amp;',$_SERVER['QUERY_STRING']));// GET-Parameter mit ? (falls vorhanden), die beim Aufruf benutzt wurden
define("ip_address",getenv('REMOTE_ADDR'));// IP-Address of the visitor
define("my_email","marcus.tressl@manchester.ac.uk"); // e-mail of the owner
define("timestamp",time()); // UNIX-time. An integer
define("timedate",date('Y-m-d H:i:s',timestamp));// when modifying the mask, make sure that the function strtotime can still understand the mask
define('referer',str_replace ('&','&amp;',array_key('HTTP_REFERER',$_SERVER,'')));
define("public_pwd_file",dir_include."public_key.txt");// dir has to exist
define("host", "http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/");// the URL of the hosts homedirectory with trailing / (where the owner of this script has write-access)
define("host_local","http://localhost/html/RAAG/www/");// the URL of the local host with trailing /  (which might serve as a mirror of "host")
define("I_am_local",!is_int(strpos ( my_url,host)));// 'true' if at local_host, 'false' if at host
//$value= ( expression ) ? value_if_expression_is_true  :  value_if_expression_is_false
if (I_am_local) define("reference_url",'');
	else define("reference_url",host);
define("my_path_on_host",str_replace ( my_filename, '',str_replace ( host_local, '',str_replace ( host, '', my_url))));// the path of the current script with trailing / if nonvoid, relative to "host", "local_host" respectively
//																									is here automatically extracted from "my_url" and "host", "host_local"
//  		ab PHP 5 steht die Funktion str_ireplace zur Verfuegung (case insensitive version of str_replace):
//define("my_path_on_host",str_ireplace ( my_filename, '',str_ireplace ( host_local, '',str_ireplace ( host, '', my_url))));// the path of the current script, relative to "host", "local_host" respectively
////																									is here automatically extracted from "my_url" and "host", "host_local"
define("base_dir",getcwd());
//------------------------------------------------------------------- DEFINITIONS: CODE TEMPLATES ---------------------------------------------------------------------------------------------------------
define("space","&nbsp;&nbsp;&nbsp;&nbsp;");
define("spaceX",space.space.space.space);
define ('DOCTYPE','<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">');
define ('CharacterEncoding','<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">');
define('html_check_links', '
<hr><div align="center"><a href="http://validator.w3.org/" class="pale">Manual HTML</a>'.space.'
<a href="http://validator.w3.org/check/referer" class="pale">Automatic HTML</a>'.space.space.space.'
<a href="http://jigsaw.w3.org/css-validator/#validate-by-input" class="pale">Manual CSS</a>'.space.'
<a href="http://jigsaw.w3.org/css-validator/check/referer" class="pale">Automatic CSS</a>'.space.space.space.'
<a href="http://validator.w3.org/checklink" class="pale">Manual Links</a>'.space.'
<a href="http://validator.w3.org/checklink?uri='.my_url.'" class="pale">Automatic Links</a>'.
//  the standard options for the automatic link checker is:    &amp;hide_type=all&amp;depth=&amp;check=Check
'</div><hr>'
);
define('html_last_modified', '<div align="right">Site maintained by
<a href="http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/index.php">Marcus Tressl</a>. Last modified: '.
 date( "l, jS F Y.", getlastmod() )
.'</div>');


//--------------------------------------------------------- DEFINITIONS:  LOCAL CONSTANTS-------------------------------------------------------------------------------------------------------------------------
//---------------------------------------------------------END CONSTANTS-------------------------------------------------------------------------------------------------------------------------
/*
---------------------------------------------------------- FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
function array_key( $key , $array , $alternative){
	return (array_key_exists($key , $array ) ) ? $array[$key] : $alternative;
}//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
/*
---------------------------------------------------------- END FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
echo DOCTYPE.'<html><head>'.CharacterEncoding;
?>
<META name="DC.Language" content="en">
<META name="DC.Format" content="text/html">
<META name="DC.Type" content="Text">
<META name="DC.Identifier" content="<?php echo host.my_filename;?>">
<META name="DC.Publisher" content="Marcus Tressl">
<META name="DC.Description" content="Model Theory, Leeds-Manchester">
<META name="DC.Title" content="Model Theory, Leeds-Manchester">
<META name="keywords" lang="en"
      content="mathematics, logic, model theory">
<META http-equiv="content-type" content="text/html; charset=ISO-8859-1">

<META name="robots" content="index">
<META name="revisit-after" content="5 days">
<META http-equiv="cache-control" content="no-cache">
<META http-equiv="pragma" content="no-cache">
<META http-equiv="expires" content="3600">
<TITLE>Model Theory, Leeds-Manchester</TITLE>
</HEAD>

<!--<body style="background-image: url(<?php echo dir_graphics;?>gradient69886225.png); background-repeat: repeat-x; background-color: #ffeecc; ">-->

 <BODY>
<P>

<br><br>
<p align="center">
<font size="4"><b>This seminar series is continued as <a href="LYMoTS.php">LYMoTS</a></b>.</font>
<br>

<table width="100%" border="0">
  <tr>
    <td width="28%" height="135">
<!--	<a href="http://ihp-raag.org/"><img alt="RAAG_NETWORK.gif" border=0 src="graphics/raag_network.gif" align="right"></a>-->
	</td>
    <td width="45%">
      <div align="center">
        <p><font size="4">Joint Model Theory Seminar of Leeds and Manchester</font>
      </div>
    </td>
    <td width="37%"></td>
  </tr>
</table>

<!--<h3 align="center">The 9<sup>th</sup> meeting will take place on Saturday, May 25<sup>th</sup>, 2013 in Manchester</h3>

<div align="center">
Program and directions will be announced here when they become available.</div>-->

<h3 align="center">Program of the 9<sup>th</sup> meeting on May 25<sup>th</sup>, 2013 in Manchester</h3>
<table width="90%" border="1" align="center">
<tr>
<td>10.30-11.00:</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td>11.00-12.00:</td>
<td><b><a href="">Mohsen Khani</a></b> (Manchester)</td>
<td>On the first order theory of a dense pair and a discrete group</td>
</tr>
<tr>
<td>12.15-13.15:</td>
<td><b><a href="http://www1.maths.leeds.ac.uk/pure/logic/homepages/bwilliams.html">David Bradley-Williams</a></b> (Leeds)</td>
<td>Constructing limits of betweenness relations
</td>
</tr>
<tr>
<td>13.30-15.15:</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td>15.15-16.15:</td>
<td><b><a href="">Nikesh Solanki</a></b> (Manchester)</td>
<td>The uniform companion of large differential field expansions in characteristic zero</td>
</tr>
<tr>
<td>16.30-17.30:</td>
<td><b><a href="http://www.maths.leeds.ac.uk/index.php?id=263&uid=1093">Davide Penazzi</a></b> (Leeds)</td>
<td>Talking with integrable people
</td>
</tr>
<tr>
<td>6pm</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue Frank Adams room 1, <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, University of Manchester.
</center>

<br><br><br>



<h3 align="center">Program of the 8<sup>th</sup> meeting on November 24<sup>th</sup>, 2012 in Leeds</h3>
<table width="90%" border="1" align="center">
<caption>
Venue MALL 1,  Level 8, School of Mathematics, University of Leeds.
<a href="http://www1.maths.leeds.ac.uk/pure/geometry/gtcg/travel.html">Directions</a>
</caption>
<tr>
<td>10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td>11.00-12.00</td>
<td><b><a href="http://www1.maths.leeds.ac.uk/pure/logic/homepages/barham.html">Robert Barham</a></b> (Leeds)</td>
<td>The reconstruction of cycle-free partial orders from their automorphism groups</td>
</tr>
<tr>
<td>12.15-13.15</td>
<td><b><a href="">Gareth Jones</a></b> (Manchester)</td>
<td>Rational values of some analytic functions</td>
</tr>
<tr>
<td>13.15-15.00</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td>15.00-16.00</td>
<td><b><a href="">Nathana&euml;l Mariaule</a></b> (Manchester) </td>
<td>On the decidability of the p-adic exponential ring</td>
</tr>
<tr>
<td>16.00-16.30</td>
<td>Coffee</td>
<td></td>
</tr>
<tr>
<td>16.30-17.30</td>
<td><b><a href="http://www.ronnienagloo.webspace.virginmedia.com/">Ronnie Nagloo</a></b> (Leeds)</td>
<td>The Painlevé  equations</td>
</tr>
<tr>
<td>18.00-onwards</td>
<td>pub and dinner</td>
<td>Dinner will be most probably at a persian restaurant.</td>
</tr>
</table>

<br><br><br>

<h3 align="center">Program of the 7<sup>th</sup> meeting on May 5<sup>th</sup>, 2012 in Manchester</h3>
<table width="90%" border="1" align="center">
<tr>
<td>10.30-11.00:</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td>11.00-12.00:</td>
<td><b><a href="">James Dixon</a></b> (Manchester)</td>
<td>Real closed rings of functions on the line</td>
</tr>
<tr>
<td>12.15-13.15:</td>
<td><b><a href="">Cong Chen</a></b> (Leeds)</td>
<td>Some not always entertaining stories about connected components of groups
</td>
</tr>
<tr>
<td>13.30-15.15:</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td>15.15-16.15:</td>
<td><b><a href="http://www.maths.leeds.ac.uk/index.php?id=263&uid=1045">Dugald Macpherson</a></b> (Leeds)</td>
<td>Chains of finite structures and finitary o-minimality</td>
</tr>
<tr>
<td>16.30-17.30:</td>
<td><b><a href="http://www.maths.manchester.ac.uk/~avb/index.html">Alexandre Borovik</a></b> (Manchester)</td>
<td>First Approaches to the Hrushovski Programme
</td>
</tr>
<tr>
<td>6pm</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue Frank Adams room 1, <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, University of Manchester.
</center>

<br><br><br>

<h3 align="center">Program of the 6<sup>th</sup> meeting on November 12<sup>th</sup>, 2011 in Leeds</h3>
<table width="90%" border="1" align="center">
<caption>
Venue MALL 1,  Level 8, School of Mathematics, University of Leeds.
<a href="http://www1.maths.leeds.ac.uk/pure/geometry/gtcg/travel.html">Directions</a>
</caption>
<tr>
<td>10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td>11.00-12.00</td>
<td><b><a href="http://www1.maths.leeds.ac.uk/pure/logic/homepages/andres.html">Andres Aranda Lopez</a></b> (Leeds)</td>
<td>Supersimple binary homogeneous structures</td>
</tr>
<tr>
<td>12.15-13.15</td>
<td><b><a href="http://www1.maths.leeds.ac.uk/~pillay/">Anand Pillay</a></b>  (Leeds)</td>
<td>On Levi subgroups of groups definable in o-minimal structures</td>
</tr>
<tr>
<td>13.15-15.00</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td>15.00-16.00</td>
<td><b><a href="http://maths.ucd.ie/~astier/">Vincent Astier</a></b> (Dublin) </td>
<td>Elementary equivalence of lattices of open sets definable in o-minimal expansions of fields</td>
</tr>
<tr>
<td>16.00-16.30</td>
<td>Coffee</td>
<td></td>
</tr>
<tr>
<td>16.30-17.30</td>
<td><b><a href="http://www.cs.man.ac.uk/~hsimmons/">Harold Simmons</a></b> (Manchester)</td>
<td>Rank, length, and dimension</td>
</tr>
<tr>
<td>18.00-onwards</td>
<td>pub and dinner</td>
<td>Dinner will be most probably at a chinese restaurant 15 min walk from the station.</td>
</tr>
</table>


<br><br><br>

<h3 align="center">Program of the 5<sup>th</sup> meeting on June 25<sup>th</sup>, 2011 in Manchester</h3>
<table width="90%" border="1" align="center">
<tr>
<td>10.30-11.00:</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td>11.00-12.00:</td>
<td><b><a href="http://www.maths.manchester.ac.uk/~mprest/">Mike Prest</a></b> (Manchester)</td>
<td>Kinds of sorts</td>
</tr>
<tr>
<td>12.15-13.15:</td>
<td><b><a href="http://www.fmf.uni-lj.si/si/imenik/3136/">Igor Klep</a></b> (Ljubljana)</td>
<td>Connes' Embedding Conjecture
(<a href="abstractIgorKlep.txt">abstract</a>)
</td>
</tr>
<tr>
<td>13.30-15.15:</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td>15.15-16.15:</td>
<td><b><a href="http://people.maths.ox.ac.uk/zilber/">Boris Zilber</a></b> (Oxford)</td>
<td>Presheaf of topological structures associated with a noncommutative algebra</td>
</tr>
<tr>
<td>16.30-17.30:</td>
<td><b><a href="http://www.amsta.leeds.ac.uk/pure/logic/homepages/alex.html">Alexandra Omar Aziz</a></b> (Leeds)</td>
<td>Type-definable groups in separably closed fields</td>
</tr>
<tr>
<td>6pm</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue Frank Adams room 1, <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, University of Manchester.
</center>

<br><br><br>

<h3 align="center">Program of the fourth meeting on October 16th, 2010 in Leeds</h3>
<table width="90%" border="1" align="center">
<caption>
Venue Leonard Rogers room (8.22d), School of Mathematics, University of Leeds.
<a href="http://www.maths.leeds.ac.uk/school/contacts/#maps">Directions</a>
</caption>
<tr>
<td>10.30-11.00</td>
<td>Arrival and coffee</td>
<td>Title</td>
</tr>
<tr>
<td>11.00-12.00</td>
<td><b><a href="http://users.uoa.gr/~rsklinos/">Rizos Sklinos</a></b> (Leeds)</td>
<td>Homogeneity in the Free Group</td>
</tr>
<tr>
<td>12.15-13.15</td>
<td><b><a href="http://www.math.uni.wroc.pl/~gismat/">Jakub Gismatullin</a></b>  (Leeds)</td>
<td>Absolute conectedness of some algebraic groups</td>
</tr>
<tr>
<td>13.15-15.00</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td>15.00-16.00</td>
<td><b><a href="">Lorna Gregory</a></b> (Manchester) </td>
<td>Decidability of the theory of modules over a commutative valuation domain</td>
</tr>
<tr>
<td>16.00-16.30</td>
<td>Coffee</td>
<td></td>
</tr>
<tr>
<td>16.30-17.30</td>
<td><b><a href="">Gareth Jones</a></b> (Manchester)</td>
<td>Generating the Pfaffian closure using total Pfaffian functions</td>
</tr>
<tr>
<td>18.00-onwards</td>
<td>pub and dinner</td>
<td></td>
</tr>
</table>

<br><br><br>

<h3 align="center">Program of the third meeting on April 24th, 2010 in Manchester</h3>
<table width="90%" border="1" align="center">
<tr>
<td>11.00-12.00:</td>
<td><b><a href="">Gareth Jones</a></b> (Manchester)</td>
<td>Counting rational points on certain Pfaffian surfaces</td>
</tr>
<tr>
<td>12.15-13.15:</td>
<td><b><a href="http://www.maths.manchester.ac.uk/~mkambites/">Mark Kambites</a></b> (Manchester)</td>
<td>Groups acting on semimetric spaces and quasi-isometries of monoids</td>
</tr>
<tr>
<td>13.30-15.30:</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td>15.30-16.30:</td>
<td><b><a href="">Deborah Lockett</a></b> (Leeds)</td>
<td>Homomorphism-homogeneous relational structures</td>
</tr>
<tr>
<td>16.45-17.45:</td>
<td><b><a href="http://www.maths.leeds.ac.uk/~gboxall/">Gareth Boxall</a></b> (Leeds)</td>
<td>Expansions which introduce no new open sets</td>
</tr>
<tr>
<td>6pm</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue Frank Adams room 1, <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, Manchester.
</center>

<br><br><br>

<h3 align="center">Program of the second meeting on November 14, 2009 in Leeds</h3>
<table width="90%" border="1" align="center">
<tr>
<td>11.00-12.00:</td>
<td><b><a href="http://www.maths.leeds.ac.uk/pure/staff/macpherson/macpherson.html">Dugald Macpherson</a></b> (Leeds)</td>
<td>NIP theories and VC-density</td>
</tr>
<tr>
<td>12.00-12.30:</td>
<td><b><a href="http://www.amsta.leeds.ac.uk/pure/logic/homepages/kestner.html">Charlotte Kestner</a></b> (Leeds)</td>
<td>Measures and Modules</td>
</tr>
<tr>
<td>12.30-13.00:</td>
<td><b><a href="">Davide Penazzi</a></b> (Leeds)</td>
<td>Reductions of elliptic curves over a real closed field</td>
</tr>
<tr>
<td>13.00-15.00:</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td>15.00-16.00:</td>
<td><b><a href="http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/index.php">Marcus Tressl</a></b> (Manchester)</td>
<td>Widening the decidability of real closed fields</td>
</tr>
<tr>
<td>16.00-17.00:</td>
<td><b><a href="">Richard Harland</a></b> (Manchester)</td>
<td>Pure Injectives over String Algebras</td>
</tr>
</table>


<br><br><br>

<h3 align="center">Program of the first meeting on April 25, 2009 in Manchester</h3>

<table width="90%" border="1" align="center">
<tr>
<td>11.00-12.00:</td>
<td><b><a href="http://www.maths.manchester.ac.uk/~awilkie/">Alex Wilkie</a></b> (Manchester)</td>
<td>On analytic expansions of the complex field</td>
</tr>
<tr>
<td>12.15-13.15:</td>
<td><b><a href="">Philip Bridge</a> and <a href="">Simon Perera</a></b> (Manchester)</td>
<td>Model theory of modules and the crucial role of pp-formulas</td>
</tr>
<tr>
<td>13.30-15.30:</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td>15.30-16.30:</td>
<td><b><a href="http://www.amsta.leeds.ac.uk/~pillay/">Anand Pillay</a></b> (Leeds)</td>
<td>Stability theory and the free group</td>
</tr>
<tr>
<td>16.45-17.45:</td>
<td><b><a href="http://www.maths.leeds.ac.uk/Pure/staff/truss/truss.html">John Truss</a></b> (Leeds)</td>
<td>Countable homogeneous multipartite graphs</td>
</tr>
<tr>
<td>6pm</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
<!--Venue Frank Adams room 1, <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, Manchester.-->
</center>
<br>


<hr>
<h3 align="center">Links</h3>
<center>
<a href="http://www.logique.jussieu.fr/modnet/Publications/Preprint%20server/">Model Theory Preprint Server</a>
<br>
<a href="http://www.amsta.leeds.ac.uk/pure/logic/seminar.html">Logic Seminar Leeds</a>
<br>
<a href="http://www.mims.manchester.ac.uk/events/seminars/logic.php">Logic Seminar Manchester</a>
<br>
<a href="http://www.logique.jussieu.fr/MALOA/">MALOA</a> (Marie Curie Training Network in Mathematical Logic)
</center>

<!--<?php echo html_check_links;?>-->
<hr>
<?php echo html_last_modified;?>
</body></html>

