<?php
/*
************************************************************
 THIS FILE IS CURRENTLY USED BY

C:\html\www\csvViewer.php
C:\html\www\urlopen.php
C:\html\www\index.php
C:\html\www\teaching\RealAnalysis\index.php
C:\html\www\csvEdit.php
C:\html\RAAG\csvEdit.php   (identical copy of C:\html\www\csvEdit.php)
C:\html\RAAG\spec\index.php
C:\html\RAAG\index.php

*************************************************************
*/
//---------------------------------------------------------GLOBAL CONSTANTS-------------------------------------------------------------------------------------------------------------------------
define("base_dir",getcwd());
define("my_url","http://".$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF']);// the full url of this script
define("my_filename",basename(my_url));// the filename (containing extension) of this script w/o any path
define("my_url_path", str_replace(my_filename,'',my_url)); //the URL of the homedirectory of this script with trailing / (where the owner of this script has write-access)
define("ip_address",getenv('REMOTE_ADDR'));// IP-Address of the visitor
//$IP=$_SERVER['REMOTE_ADDR'];// IP-Address of the visitor
define("my_email","marcus.tressl@manchester.ac.uk"); // e-mail of the owner
define("timestamp",time()); // UNIX-time. An integer
define("timedate",date('Y-m-d H:i:s',timestamp));// when modifying the mask, make sure that the function strtotime can still understand the mask
//---------------------------------------------------------LOCAL CONSTANTS-------------------------------------------------------------------------------------------------------------------------
$Host['manchester-unix']['web']="http://oldwww.ma.man.ac.uk/raag/";
$Host['manchester-unix']['web']="http://www.maths.manchester.ac.uk/raag/";
$Host['manchester-unix']['local']="http://localhost/html/RAAG/";
$Host['manchester_pdrive']['web']="http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/";
$Host['manchester_pdrive']['local']="http://localhost/html/www/";
$Host['manchester-spec']['web']="http://www.maths.manchester.ac.uk/raag/spec/";
$Host['manchester-spec']['local']="http://localhost/html/RAAG/spec/";
$Host['manchester-spec-alt']['web']="http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/spec/";
$Host['manchester-spec-alt']['local']="http://localhost/html/www/spec/";
$Host['regensburg']['web']="http://www.uni-regensburg.de/Fakultaeten/nat_Fak_I/RAAG/";
$Host['regensburg']['local']="http://localhost/html/RAAG_regensburg/";
//define("counterGETname","h4agR67dgWhai");
//define("counterOFFtext","cbsR7jdgZ71MO91");
define("counterGETname","zugang");
define("counterOFFtext","L8c38j4h671JHkd$91");
define("counterGETdelete","LoescheHost");
define("counterGETbackupDel","BackupLoescheHost");
define("hiddenWWWkey","px");
define("hiddenWWWvalue","ipinfo");
define("csvDelimiter",',');
define("csvEnclosure",'"');
define("csvEscape",'\\');
define("csvSeparate",csvEnclosure.csvDelimiter.csvEnclosure);
define("recentVisitsPeriod",24);
//--------------------------------------------------------- DEFINITIONS: Files ---------------------------------------------------------------
//define("raagCounter",$Host['manchester-unix']['web']."include/counter.data");
//define("specCounter",$Host['manchester-spec']['web']."counter.data");
//define("teachingCounter",$Host['manchester_pdrive']['web']."teaching/RealAnalysis/counter.data");
//define("homepageCounter",$Host['manchester_pdrive']['web']."teaching/RealAnalysis/counter.data");
define("csvViewer","csvViewer.php");
define("csvEdit","csvEdit.php");
//--------------------------------------------------------- DEFINITIONS: COLORS ---------------------------------------------------------------
define("color_red","#FF0000"); //use it as  echo '<span style="color:'.color_red.'">';
define("color_SpringGreen","#4AA02C"); //  <span style="color:#4AA02C"></span>
define("color_green","#008000");
define("color_orange","#CA6500");
//------------------------------------------------------------------- DEFINITIONS: CODE TEMPLATES ---------------------------------------------------------------------------------------------------------
define("space",str_repeat ( "&nbsp;" , 4 ));
define("spaceX",str_repeat ( space , 4 ));

define("CRLF",chr(13).chr(10));
define("CRLFTAB",chr(13).chr(10).chr(9));
define ('DOCTYPE','<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">');
define ('CharacterEncoding','<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">');
define('html_check_links', '
<div align="center"><a href="http://validator.w3.org/" class="pale">Manual HTML</a>'.space.'
<a href="http://validator.w3.org/check/referer" class="pale">Automatic HTML</a>'.space.space.space.'
<a href="http://jigsaw.w3.org/css-validator/#validate-by-input" class="pale">Manual CSS</a>'.space.'
<a href="http://jigsaw.w3.org/css-validator/check/referer" class="pale">Automatic CSS</a>'.space.space.space.'
<a href="http://validator.w3.org/checklink" class="pale">Manual Links</a>'.space.'
<a href="http://validator.w3.org/checklink?uri='.my_url.'" class="pale">Automatic Links</a>'.
//  the standard options for the automatic link checker is:    &amp;hide_type=all&amp;depth=&amp;check=Check
'</div>'
);
define('html_last_modified', '<div align="right">Site maintained by
<a href="'.$Host['manchester_pdrive']['web'].my_filename.'">Marcus Tressl</a>. Last modified: '.
 date( "l, jS F Y.", getlastmod() )
.'</div>');
//---------------------------------------------------------END CONSTANTS-------------------------------------------------------------------------------------------------------------------------
?>
