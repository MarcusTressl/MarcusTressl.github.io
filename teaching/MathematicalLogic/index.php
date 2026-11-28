<?php
define("dir_include","../../include/");// dir has to exist
//include(dir_include.'constants.php');

/*
************************************************************
 THIS FILE IS CURRENTLY USED BY

---- OUTDATED. COPIED FROM PredicateLogic\index.php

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
//---------------------------------------------------------END CONSTANTS.PHP-------------------------------------------------------------------------------------------------------------------------

define("dir_graphics",dir_include."graphics/");// dir has to exist
define("host", $Host['manchester_pdrive']['web']);// the URL of the hosts homedirectory with trailing / (where the owner of this script has write-access)
define("I_am_local",!is_int(stripos ( my_url,host)));// 'true' if at local_host, 'false' if at host
define('referer',str_replace ('&','&amp;',array_key('HTTP_REFERER',$_SERVER,'')));
define ('course_code','33021');
define ('course_title',"Mathematical Logic");
define('homepage','http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/teaching/MathematicalLogic/index.php');
define("MondayInductionWeek","15.09.2014");
define("TimeStampNow",strtotime ( 'now'));
define("counter_logfile","counter.data");
define("counter_expire",0); // ip expires after counter_expire seconds
if (I_am_local OR is_int (strpos(referer,counterGETname.'='.counterOFFtext)) OR  $_GET[counterGETname]==counterOFFtext ){
	define("private_mode",TRUE);
}
else define("private_mode",FALSE);
/*
---------------------------------------------------------- FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
function week($int){
//	$first_monday=mktime ( 12,0, 0, 9, 26 , 2011); //timestamp of 12:00:00 on Sept 26    2011

$Monday=strtotime ( MondayInductionWeek.' +'.$int.' week'); // timestamp of monday of $int week
$Friday=strtotime ( MondayInductionWeek.' +4 day +'.$int.' week'); // timestamp of Friday of $int week
$Sunday=strtotime ( MondayInductionWeek.' +6 day +'.$int.' week'); // timestamp of Sunday of $int week
$text='';
if ($Monday<=TimeStampNow && TimeStampNow<=$Sunday){$text='<span style="color: Green">';}
$text=$text.'Week '.$int.': '.date("M j",$Monday).' - '.date("M j",$Friday);
if ($Monday<=TimeStampNow && TimeStampNow<=$Sunday){$text=$text.'</span>';}
return $text;
}//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function DisplayAfter($timestamp,$stringAfterTimestamp,$stringBeforeTimestamp){
 if ($timestamp<=TimeStampNow){$stringBeforeTimestamp=$stringAfterTimestamp;}
return $stringBeforeTimestamp;
}//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function StandardRow($week,$notes,$sheet){
$text='
<tr>
	<td align="left">'.week($week).'
	</td>';
	$Wednesday=strtotime ( MondayInductionWeek.' +2 day +'.$week.' week');
//if ($Wednesday<=TimeStampNow OR !file_exists($notes.'.pdf'))
//	{
//		$text=$text.'
//			<td align="center">
//			<a href="'.$notes.'.pdf">Section '.$notes.'</a>
//     		</td>
//			<td align="center">
//     		<a href="examples'.$sheet.'.pdf"> Sheet '.$sheet.'</a></td></tr>';
//	}
//else
//	{
		$text=$text.'
		<td align="center" colspan="2">
		Available on '.date('M j',$Wednesday).'</td></tr>';
//	}
return $text;
}//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function array_key( $key , $array , $alternative){
	return (array_key_exists($key , $array ) ) ? $array[$key] : $alternative;
}//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function format_ip($ip){
	return $ip;// disabled - might be not compatible with IPv6
	$ip=explode('.',$ip);
	foreach ($ip as $i => $value){
  		$ip[$i]=str_pad ( $value, 3 , '0', STR_PAD_LEFT);
	}
return implode ('.',$ip);
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function counterAUS($bool,$connector){
if ( $bool AND is_int (strpos(referer,counterGETname.'='.counterOFFtext))  ) return $connector.counterGETname.'='.counterOFFtext;
else return "";
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function csv2array($input,$delimiter,$enclosure,$escape){;// from 5.3.0 on str_getcsv is available
    $fields=explode($enclosure.$delimiter.$enclosure,substr($input,1,-1));
    foreach ($fields as $key=>$value)
        $fields[$key]=str_replace($escape.$enclosure,$enclosure,$value);
    return($fields);
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function array2csv($input,$delimiter,$enclosure,$escape){
    foreach ($input as $key=>$value)
        $input[$key]=str_replace($enclosure,$escape.$enclosure,$value);
    return $enclosure.implode($enclosure.$delimiter.$enclosure,$input).$enclosure;
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function MultiLineToArray($string){//  if $string is not of type 'string', this will return an array of length 0
	if (!is_string($string) ) return array();
	$string=str_replace(chr(10),chr(13),$string);
	$string=str_replace(chr(13).chr(13),chr(13),$string);
return explode(chr(13),$string);
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function counter(){
//	if (!file_exists(counter_logfile) OR is_int(strpos ( referer,host))) return "";
	if (!file_exists(counter_logfile) ) return "";
//	if ( !(fileperms (counter_logfile) & 00002 )) return "";
	$i=0;
	while  (!is_writable ( counter_logfile ) AND $i++ < 3 ) {
		sleep(1);
	}

	$loggedips=file_get_contents(counter_logfile);
	if ($loggedips===FALSE) return"";
	$loggedips=MultiLineToArray($loggedips);
	$loggedips=array_diff ( $loggedips , array("") );
	$L=count($loggedips);
	$badhit= false;
	if (counter_expire>0){
		foreach ( $loggedips as $line){
			$line = csv2array($line,csvDelimiter,csvEnclosure,csvEscape);
			if (($line[2]==ip_address) AND (timestamp - strtotime($line[1])< counter_expire)) $badhit= true;
		}
//		for ($i=1; $i< $L; $i++){
////				$line = explode('||', trim($loggedips[$i]));
//			$line = csv2array($loggedips[$i],csvDelimiter,csvEnclosure,csvEscape);
//			if (($line[1]==ip_address) && (timestamp - strtotime($line[0])< counter_expire)) $badhit= true;
//		}
	}




//	if ($loggedips=file(counter_logfile)){
//		$L=count($loggedips);
//		$ip_formated=format_ip(ip_address);
//		if (counter_expire>0){
//			for ($i=1; $i< $L; $i++){
////				$line = explode('||', trim($loggedips[$i]));
//				$line = csv2array($loggedips[$i],csvDelimiter,csvEnclosure,csvEscape);
//				if (($line[1]==$ip_formated) && (timestamp - strtotime($line[0])< counter_expire)) $badhit= true;
//			}
//		}
//	}


	if ($badhit) return "";
	$visits=$L+1; // was $L
	$newloggedip=// was $visits."\r\n". //was  $loggedips[0]=$visits."\r\n"
			csvEnclosure.'teach'.csvSeparate.timedate.csvSeparate.ip_address.csvSeparate.
			array_key( 'QUERY_STRING' , $_SERVER , '').csvSeparate.
			gethostbyaddr(ip_address).csvSeparate.
			str_replace ( counterGETname.'='.counterOFFtext , '' , referer ).csvSeparate.'no blacklist'.csvEnclosure;
	$written=FALSE;
	$i=0;
	while ($written===FALSE AND $i++ < 5 ){
		$fp= fopen(counter_logfile, 'ab');
		$written=fputs($fp,CRLF.$newloggedip);//was $written=fputs($fp,$newloggedip.implode("",$loggedips));
		fclose($fp);
		if ($written===FALSE) sleep ( 1 );
	}
// the following is not intended to be a part of this function and is only used to find out
// why the counter.data file is permanently reset to 0 bytes
//	$written=FALSE;
//	$i=0;
//	while ($written===FALSE AND $i++ < 5 ){
//		$fp= fopen(counter_logfile.'.php', 'wb');
//		$written=fputs($fp,$newloggedip.implode("",$loggedips));//was fputs($fp,implode("",$loggedips));
//		fclose($fp);
//		if ($written===FALSE) sleep ( 1 );
//	}
// end of artificial section. Dont delete the next line
return $visits;
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

/*
---------------------------------------------------------- END FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
/*
---------------------------------------------------------- COUNTER ---------------------------------------------------------------------------------------------------------------------
*/
if ( !I_am_local AND  strpos(referer,counterGETname.'='.counterOFFtext) == FALSE) counter();
/*
---------------------------------------------------------- START of OUTPUT ---------------------------------------------------------------------------------------------------------------------
*/
// check if embedded: If one day the server of this page gets moved to vummath, this will still load the page and
// not result in an endless loop:
if(gethostbyaddr(ip_address)=="vummath.ma.man.ac.uk" AND $_GET["vummath"]!="1")
{   echo '
	<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
	<meta http-equiv="refresh" content="0; URL='.homepage.'?vummath=1">
	</body></html>
	';
	exit();
}
$week=0;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<HTML>
<HEAD>
<!--Preventing web pages from load this page in frames:-->
<script type="text/javascript">
<!--
if (self != top)
   {
   top.location.href = self.location;href;
   }
//-->
</script>
<META name="DC.Language" content="en">
<META name="DC.Format" content="text/html">
<META name="DC.Type" content="Text">
<META name="DC.Identifier" content="<?php echo homepage;?>">
<META name="DC.Publisher" content="Marcus Tressl">
<META name="DC.Description" content="<?php echo course_title;?>">
<META name="DC.Title" content="<?php echo course_title;?>">
<META name="keywords" lang="en" content="<?php echo course_title;?>">
<META http-equiv="content-type" content="text/html; charset=ISO-8859-1">

<META name="robots" content="index">
<META name="revisit-after" content="5 days">
<META http-equiv="cache-control" content="no-cache">
<META http-equiv="pragma" content="no-cache">
<META http-equiv="expires" content="3600">
<TITLE><?php echo course_title.' (MATH'.course_code.')'?></TITLE>
<style type="text/css">
<!--
.red {	color:		#DF0C06;							}
-->
</style>
</HEAD>
<?php
if ($_GET[counterGETname]==counterOFFtext) echo '<BODY background="'.dir_graphics.'backgroundGreenWhite.png">';
else echo '<BODY background="'.dir_graphics.'background.gif">';
?>


<P>

<h3 align="center"><a href="<?php echo homepage;?>">2026/27, Semester 1: <?php echo course_title.' (MATH'.course_code.')'?></a></h3>

<p align="center">Lecturers:
<?php
echo '<a href="https://personalpages.manchester.ac.uk/staff/Gareth.Jones-3/index.php'.counterAUS(TRUE,'?').'">Gareth O Jones</a> and ';
echo '<a href="http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/'.counterAUS(TRUE,'?').'">Marcus Tressl</a>';
?>
</p>

<p align="left">This course is a 20 credits level 3 course and has a space on
<a href="https://canvas.manchester.ac.uk/courses/88288">Canvas</a>.
The University page of this course may be found
<?php
echo '<a href="https://www.manchester.ac.uk/study/undergraduate/courses/2025/00590/bsc-mathematics/course-details/MATH33021#course-unit-details'.counterAUS(TRUE,'?').'">here</a> but that page is often not up to date.';
?>
</p>

<p align="left">The course has a continuations at level 4 in the <i>Model Theory</i> module and provides valuable preparation for
 the modules <i>Category Theory</i> and <i>Computation and Complexity</i>.
</p>

<b>Prerequisites and a Course Outline</b> may be found <a href="MathematicalLogic-CourseDescription.pdf">here</a>.

<br>
<br>
<b>Lecture notes and excerpt of example sheets.</b> <a href="MathematicalLogic.pdf">Lecture Notes</a> (including non-examinable material for further reading) and
<a href="Examples01.pdf">example sheet 1</a>.
You will have to work through a comparable amount of material each week.
<br><br>

<span style="color: Green">Please have a look at our <a href="WarmupQuestions.pdf"><b>warmup questions</b></a> for the start of the course together with some general advice on what is expected from students on this module.</span>


<br><br>
<b>Talk on Mathematical Logic</b>.
Here is a one hour talk <a href="https://video.manchester.ac.uk/embedded/00000000-7722-782e-0000-018253e9af80">around mathematical logic</a>
intended for second year mathematics students in the
Manchester Mathematics Society. The talk is not literally an outline of the course, but should give you
an impression of what we are after.
<br>
<br>

<b>Feedback</b> from students on the course from previous years may be found <a href="Feedback.pdf">here</a>.
<br>
<br>


<b>Timetable and rooms</b>.
<!--To be announced
<a href="https://timetabling.manchester.ac.uk/Timetables/prod2526/Programmes/">https://timetabling.manchester.ac.uk/Timetables/prod2526/Programmes/</a>-->
Please check <a href="https://timetables.manchester.ac.uk/">your personal timetable</a> for confirmation (this might need VPN):
<br>
&nbsp;&nbsp;Monday 15.00-16.00: Lecture in <a href=""></a>  Alan Turing_G.207<br>
&nbsp;&nbsp;Tuesday 9.00-10.00: Lecture in <a href=""></a>  Alan Turing_G.207<br>
&nbsp;&nbsp;Wednesday 12.00-13.00: Lecture in <a href=""></a>  Alan Turing_G.207<br>
&nbsp;&nbsp;Thursday 16.00-17.00: Tutorial in <a href=""></a>  Alan Turing_G.207<br>
&nbsp;&nbsp;Friday 11.00-12.00:  Tutorial in <a href=""></a>  Alan Turing_G.207<br>
<br>

<b>Delivery</b>. The course will be taught in classical form, i.e. through in person lectures (3 per week) as well as <span style="color: Red">two tutorials for each student every week</span>.
All lectures will be podcasted.

<br><br>
<b>Weekly learning plans, study material and a discussion board</b> may be accessed on the
<a href="https://canvas.manchester.ac.uk/courses/88288">Canvas</a> platform once the course has started.


<br>


<br>

<b>Textbooks:</b> Self contained notes can be found <a href="MathematicalLogic.pdf">here</a>. A variety of other sources is available online from the library (We recommend the books of Goldrei and Prestel-Delzell
if you want to get a first impression):
<ul>
<li>Goldrei, Derek;
<a href="https://manchester.primo.exlibrisgroup.com/permalink/44MAN_INST/bofker/alma992976946311601631">
<span class="title">Propositional and Predicate Calculus: A Model of Argument</span></a>;
 Springer London, 2005. ISBN : 9781846282294
</li>
<li>Kunen, Kenneth;
<a href="https://www.librarysearch.manchester.ac.uk/permalink/44MAN_INST/bofker/alma992976007810801631">
<span class="title"> The foundations of mathematics</span></a>;
 College Publications, London, 2009
</li>
<li>Ciesielski, Krzysztof;
<a href="https://www.librarysearch.manchester.ac.uk/permalink/44MAN_INST/bofker/alma992984431392001631">
<span class="title"> Set theory for the working mathematician</span></a>;
 London Mathematical Society Student Texts, vol. 39, 1997
</li>
<li>Alexander Prestel, Charles N. Delzell;
<a href="https://manchester.primo.exlibrisgroup.com/permalink/44MAN_INST/bofker/alma992976923079401631">
<span class="title">Mathematical Logic and Model Theory</span></a>;
 Springer, London, 2011. ISBN : 9781447121756
</li>
<li>
Enderton, Herbert B; <a href="http://man-fe.hosted.exlibrisgroup.com/MU_VU1:44MAN_ALMA_DS21134963580001631">A mathematical introduction to logic</a>.
Second edition. Harcourt/Academic Press, Burlington, MA, 2001. xii+317 pp. ISBN: 0-12-238452-0
</li>
<li>Cori, Ren&eacute;, Lascar, Daniel;
<a href="http://man-fe.hosted.exlibrisgroup.com/MU_VU1:44MAN_ALMA_DS21154144760001631">
<span class="title">Mathematical logic. A course with exercises. Part I.</span></a>
Propositional Calculus, Boolean algebras, predicate calculus. Translated from the 1993 French original by Donald H. Pelletier. With a foreword to the original French edition by Jean-Louis Krivine and a foreword to the English edition by Wilfrid Hodges. <em>Oxford University Press, Oxford,</em> 2000. xx+338 pp. ISBN: 0-19-850049-1; 0-19-850048-3
</li>
<li>
Hamilton, A. G. <a href="http://man-fe.hosted.exlibrisgroup.com/MU_VU1:44MAN_ALMA_DS21133358870001631">Logic for mathematicians</a>.
Second edition. Cambridge University Press, Cambridge, 1988. viii+228 pp. ISBN: 0-521-36865-0 03-01
</li>
</ul>


<b>Assessment.</b>
There will be a final exam in January, worth 100% in the module.
In weeks 4 and 10 there will be formative tests to provide feedback on progress and to prepare for the final exam.
You may want to have a look at a <a href="MATH33021-withFeedBack.pdf">past paper</a>, which has detailed feedback on common mistakes.
<hr>
<?php echo  html_last_modified;?>

</BODY>
</HTML>
