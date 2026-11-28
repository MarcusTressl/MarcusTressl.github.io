<?php
/*
---------------------------------------------------------- Encrypt and Decrypt FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
/**
 *	Symmetrische Textverschlüsselung mit Rijndael (AES)
 *
 *	Systemvoraussetzung:
 *	Linux / Windows
 *	PHP 4 >= 4.3.0, PHP 5
 *	libmcrypt 2.4.x oder 2.5.x
 *
 *	Verschlüsselt einen Text mit Rijndael
 *
 * 	LICENSE: GNU General Public License (GPL)
 *	This program is free software; you can redistribute it and/or modify
 *	it under the terms of the GNU General Public License version 2,
 *	as published by the Free Software Foundation.
 *
 *	@category   Verschlüsselung
 *	@author     Damir Enseleit <info@selfphp.de>
 *	@copyright  2001-2006 SELFPHP
 *	@version    $Id: aes_encrypt.php,v 0.10 2006/04/04 11:15:30 des1 Exp $
 *	@link       http://www.selfphp.de
 */

/**
 * Verschlüsselt einen Text mit Rijndael
 *
 * @param		string		$file					Die Datei, die verschlüsselt werden soll
 * @param		string		$key					Das Passwort für die Verschlüsselung
 * @param		string		$aes					Die Verschlüsselungsart
 *																		128 Bit
 *																		192 Bit
 *																		256 Bit
 *
 * @return	bool										Liefert true bei Erfolg, ansonsten false
 */

function encryptAES($file,$key,$aes)
{
	// Überprüft, ob die Datei vorhanden ist und liest sie ein
	if(file_exists($file))
		$content = file_get_contents($file);
	else
		return false;
	// Setzt den Algorithmus
	switch ($aes)
	{
		case 128:
   		$rijndael = 'rijndael-128';
   		break;
		case 192:
   		$rijndael = 'rijndael-192';
   		break;
		default:
   		$rijndael = 'rijndael-256';
	}
	// Setzt den Verschlüsselungsalgorithmus
	// und setzt den Output Feedback (OFB) Modus
	$cp = mcrypt_module_open($rijndael, '', 'ofb', '');
	// Ermittelt den Initialisierungsvector, der für die Modi CBC, CFB und OFB benötigt wird.
	// Der Initialisierungsvector muss beim Entschlüsseln den selben Wert wie beim Verschlüsseln haben.
	// Windows unterstützt nur MCRYPT_RAND
	if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN')
		$iv = mcrypt_create_iv(mcrypt_enc_get_iv_size($cp), MCRYPT_RAND);
	else
		$iv = mcrypt_create_iv(mcrypt_enc_get_iv_size($cp), MCRYPT_DEV_RANDOM);
	// Ermittelt die Anzahl der Bits, welche die Schlüssellänge des Keys festlegen
  $ks = mcrypt_enc_get_key_size($cp);
  // Erstellt den Schlüssel, der für die Verschlüsselung genutzt wird
  $key = substr(md5($key), 0, $ks);
  // Initialisiert die Verschlüsselung
  mcrypt_generic_init($cp, $key, $iv);
  // Verschlüsselt die Daten
  $encrypted = mcrypt_generic($cp, $content);
  // Extrahiert den Dateinamen
  $fileName = basename($file);
  // Speichert die verschlüsselten Daten
  $fp = fopen($fileName.".aes","w");
  fputs($fp,$encrypted);
  fclose($fp);
  // Speichert den IV-Tag
  $fp = fopen($fileName.".iv","w");
  fputs($fp,$iv);
  fclose($fp);
  // Deinitialisiert die Verschlüsselung
  mcrypt_generic_deinit($cp);
  // Schließt das Modul
  mcrypt_module_close($cp);
  return true;
}
/**
 *	Symmetrische Textverschlüsselung mit Rijndael (AES)
 *
 *	Systemvoraussetzung:
 *	Linux / Windows
 *	PHP 4 >= 4.3.0, PHP 5
 *	libmcrypt 2.4.x oder 2.5.x
 *
 *	Entschlüsselt einen Text mit Rijndael
 *
 * 	LICENSE: GNU General Public License (GPL)
 *	This program is free software; you can redistribute it and/or modify
 *	it under the terms of the GNU General Public License version 2,
 *	as published by the Free Software Foundation.
 *
 *	@category   Verschlüsselung
 *	@author     Damir Enseleit <info@selfphp.de>
 *	@copyright  2001-2006 SELFPHP
 *	@version    $Id: aes_decrypt.php,v 0.10 2006/04/04 14:22:10 des1 Exp $
 *	@link       http://www.selfphp.de
 */

/**
 * Entschlüsselt einen Text mit Rijndael
 *
 * @param		string		$file					Die Datei, die entschlüsselt werden soll
 * @param		string		$key					Das Passwort für die Entschlüsselung
 * @param		string		$aes					Die Verschlüsselungsart
 *																		128 Bit
 *																		192 Bit
 *																		256 Bit
 * @param		string		$ivFile				Die Datei, mit dem IV-Tag
 *
 * @return	mixed										Liefert den entschlüsselten Text, ansonsten false
 */

function decryptAES($file,$key,$aes,$ivFile)
{
	// Überprüft, ob die Datei vorhanden ist und liest sie ein
	if(file_exists($file) && file_exists($ivFile))
	{
		$content = file_get_contents($file);
		$iv = file_get_contents($ivFile);
	}
	else
		return false;
//		return 'file not found: '.$file;
	// Setzt den Algorithmus
	switch ($aes)
	{
		case 128:
   		$rijndael = 'rijndael-128';
   		break;
		case 192:
   		$rijndael = 'rijndael-192';
   		break;
		default:
   		$rijndael = 'rijndael-256';
	}
	// Setzt den Verschlüsselungsalgorithmus
	// und setzt den Output Feedback (OFB) Modus
	$cp = mcrypt_module_open($rijndael, '', 'ofb', '');
	// Ermittelt die Anzahl der Bits, welche die Schlüssellänge des Keys festlegen
  $ks = mcrypt_enc_get_key_size($cp);
  // Erstellt den Schlüssel, der für die Verschlüsselung genutzt wird
  $key = substr(md5($key), 0, $ks);
  // Initialisiert die Verschlüsselung
  mcrypt_generic_init($cp, $key, $iv);
  // Entschlüsselt die Daten
  $decrypted = mdecrypt_generic($cp, $content);
  // Beendet die Verschlüsselung
  mcrypt_generic_deinit($cp);
  // Schließt das Modul
  mcrypt_module_close($cp);
  return trim($decrypted);
}
/*
---------------------------------------------------------- End of Encrypt and Decrypt FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
/*
---------------------------------------------------------- Aufruf der Encrypt and Decrypt FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
//		VORSICHT es könnte Systemunverträglichkeiten (Windows vs. Unix geben)

//$public_pwd_file="anyname"; // has to exist (containing information) and has to be writable at the time when the encrypt function is called
// 	moreover for the function 'encrypt' the files "anyname.aes" and "anyname.iv" have to be
// 	in the same directory as "anyname" and have to be writable (e.g. this can be achieved if they exist and are writable (in case  you have no create rights))
function encrypt($public_pwd_file,$password){
	encryptAES($public_pwd_file,$password,256);
}
//$public_pwd_file="anyname"; // has to exist (containing information) and has to be readable at the time when the checkpwd function is called
//	moreover for the function 'chkpwd' the files "anyname.aes" and "anyname.iv" have to be
// 	in the same directory as "anyname" and have to be readable (and of course have to contain the correct information, produced by the function
//	"encrypt" above).
function checkpwd($public_pwd_file,$password){
	$decrypted=decryptAES($public_pwd_file.".aes",$password,256,$public_pwd_file.".iv");
	if ( file_get_contents($public_pwd_file ) == $decrypted){return true;}
else{return false;}
}
function get_encrypted_file($public_pwd_file,$password){
	return decryptAES($public_pwd_file.".aes",$password,256,$public_pwd_file.".iv");
}
/*
---------------------------------------------------------- End of Aufruf der Encrypt and Decrypt FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
//														BEISPIEL:


//$public_pwd_file="_DATA.txt";
//$password="beliebigesPasswort";
//encrypt($public_pwd_file,$password);
//if (!checkpwd($public_pwd_file,$password)){echo 'Erfolg';}
//else{echo 'Misserfolg';}
// Dateien die Unter Windows (Ansi) geschrieben und verschlüsselt werden, müssen
// folgendermaßen  korrekt in ein array zurückverschlüsselt werden (es geht um den Zeilenumbruch):
//$array=explode(chr(10), get_encrypted_file($public_pwd_file,$password));
//print_r($array);


?>