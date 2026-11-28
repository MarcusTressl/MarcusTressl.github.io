<?php
//---------------------------------------------------------GLOBAL CONSTANTS-------------------------------------------------------------------------------------------------------------------------
define("my_url","http://".$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF']);// the full url of this script
define("my_filename",basename(my_url));// the filename (containing extension) of this script w/o any path
define("my_parameters",$_SERVER['QUERY_STRING']);// GET-Parameter (ohne ?) die beim Aufruf benutzt wurden
define("ip_address",getenv('REMOTE_ADDR'));// IP-Address of the visitor
define("my_email","marcus.tressl@mathematik.uni-regensburg.de"); // e-mail of the owner
define("timestamp",time()); // UNIX-time. An integer
define("timedate",date('Y-m-d H:i:s',timestamp));// when modifying the mask, make sure that the function strtotime can still understand the mask
if (array_key_exists("HTTP_REFERER", $_SERVER))
	{define("referer",$_SERVER['HTTP_REFERER']);}
else{define("referer","");}
//---------------------------------------------------------LOCAL CONSTANTS-------------------------------------------------------------------------------------------------------------------------
define("host", "http://www.uni-regensburg.de/Fakultaeten/nat_Fak_I/RAAG/");// the URL of the hosts homedirectory with trailing / (where the owner of this script has write-access)
define("host_local","http://localhost/html/RAAG/");// the URL of the local host with trailing /  (which might serve as a mirror of "host")
define("I_am_local",!is_int(strpos ( my_url,host)));// 'true' if at local_host, 'false' if at host
define("host_alternative", "http://www-nw.uni-regensburg.de/~.trm22116.mathematik.uni-regensburg.de/");// the URL of an alternative host, which might hold pdf-files ( and where the owner of this script has write-access)
define("host_alternative_local", "http://localhost/html/www/");// the URL of the alternative local host /  (which might serve as a mirror of "host_alternative")
define("my_path_on_host",str_replace ( my_filename, '',str_replace ( host_local, '',str_replace ( host, '', my_url))));// the path of the current script with trailing / if nonvoid, relative to "host", "local_host" respectively
//																									is here automatically extracted from "my_url" and "host", "host_local"
//  		ab PHP 5 steht die Funktion str_ireplace zur Verfuegung (case insensitive version of str_replace):
//define("my_path_on_host",str_ireplace ( my_filename, '',str_ireplace ( host_local, '',str_ireplace ( host, '', my_url))));// the path of the current script, relative to "host", "local_host" respectively
////																									is here automatically extracted from "my_url" and "host", "host_local"
//
//define("call_parameters","?key=org");// default parameter which are necessary to call the current script, which might be obligatory.
//define("project_name","spectral_spaces");
define("data_file_index","index.data");// file has to exist in "host.my_path_on_host"
define("dir_preprints","preprints/");// dir has to exist
define("data_file_preprints",dir_preprints."preprints.data");// file has to exist
define("dir_graphics",dir_include."graphics/");// dir has to exist
//define("style_file","style_".project_name.".html");//file has to exist in "host.my_path_on_host"
//define ("title","Spectral Spaces - Homepage");
define("counter_logfile",dir_include."counter.data");
define("counter_expire",300); // ip expires after counter_expire seconds
//define("head_file",dir_include."head.html"); // ip expires after counter_expire seconds
//---------------------------------------------------------END CONSTANTS-------------------------------------------------------------------------------------------------------------------------
/*
---------------------------------------------------------- FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
function counter(){
	if (!file_exists(counter_logfile) OR is_int(strpos ( referer,host))) return "";
	if ( !(fileperms (counter_logfile) & 00002 )) return "";
	$visits=0;
	$badhit= false;
	if ($loggedips=file(counter_logfile)){
		$visits=trim($loggedips[0]);
		$L=count($loggedips);
		$ip_formated=format_ip(ip_address);
		for ($i=1; $i< $L; $i++){
			$line = explode('||', trim($loggedips[$i]));
			if (($line[1]==$ip_formated) && (timestamp - strtotime($line[0])< counter_expire))
				$badhit= true;
		}
	}
	if ($badhit) return "";
	$visits++;
	$loggedips[0]=$visits."\r\n".timedate."||".$ip_formated."||".gethostbyaddr(ip_address)."||". referer."\r\n";
	$fp= fopen(counter_logfile, 'w');
	fputs($fp,implode("",$loggedips));
	fclose($fp);
return $visits;
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function array_key( $key , $array , $alternative){
	if (array_key_exists($key , $array ) ) return $array[$key];
	else return $alternative;
}//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function email($address){
$ad=explode('@',$address);
return  '<script language="JavaScript" TYPE="text/javascript"><!--
var prefix=\''.$ad[0].'\';var suffix=\''.$ad[1].'\';
document.write(\'<A href="mailto:\' + prefix + \'@\'+ suffix + \'">\' + prefix + \'@\'+ suffix + \'</a>\');//--></script>
';
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function bottom(){ return '
<hr>
 <A HREF="'.my_filename.'">Server Home Page</A>
</BODY></HTML>
';
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function format_ip($ip){
	$ip=explode('.',$ip);
	foreach ($ip as $i => $value){
  		$ip[$i]=str_pad ( $value, 3 , '0', STR_PAD_LEFT);
	}
return implode ('.',$ip);
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function prehead(){ return
'<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<HTML>
<HEAD>
<META http-equiv="content-type" content="text/html; charset=ISO-8859-1">
';
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function head(){ return
'</HEAD>
<BODY background="'.dir_graphics.'background.gif">
<table width="100%" border="0">
  <tr>
    <td width="20%"></td>
    <td width="60%">
      <div align="center">
        <p><font size="5">Real Algebraic and Analytic Geometry</font><p>
          <font size="4"><a href="'.host.'">Preprint Server</a></font>
      </div>
    </td>
    <td width="20%"><a href="http://ihp-raag.org/"><img alt="RAAG_NETWORK.gif" border=0 src="'.dir_graphics.'raag_network.gif" align="right"></a></td>
  </tr>
</table>
<hr>
';	}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

/*
---------------------------------------------------------- END FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
?>
