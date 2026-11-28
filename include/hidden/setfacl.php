#!/usr/local/bin/php
<?php  // >
/********************************************************************
 *                   Skript zum setzen eines FACLs                  *
 *                          (setfacl.php)                           *
 *                                                                  *
 ********************************************************************/

  require_once 'rz_debug.php3';

//echo "argc=$argc\n";
//rz_debug_show_var('$argv', $argv);

  $name = basename ($argv[0]);
  if ($name == 'hide') $argv[] = '-h';
  if ($name == 'clearfacl') $argv[] = '-c';
  if ($name == 'grantserver') $argv[] = '-w';
  $argc = sizeof($argv);

//rz_debug_show_var('argv', $argv);

  if ($argc > 2)
    { for ($i = 1; $i < $argc; $i++) // >
        { $par = $argv[$i];
          if ($par{0} == '-')  // Option
            { for ($j = 1; $j < strlen($par); $j++) // >
                { switch ($l = strtolower($par{$j}) )
                    { case 'r':
                        $rekursiv = TRUE;
                        break;
                      case 'x':
                        $execute = TRUE;
                      case 'c':
                        $free = TRUE;
                        break;
                      case 'h':
                        $hide = TRUE;
                        break;
                      case 's':                    // grantServer
                      case 'w':
                        $write = TRUE;
                        break;
                      case 'g':
                        $group = TRUE;
                        break;
                      default:
                        echo "Option '-$l' nicht bekannt\n";
                        $error = true;
                        break;
                    }
                }
            }
          else
            { if (!$d_liste || !in_array($par, $d_liste) ) $d_liste[] = $par;
            }
        }
    }
  else
    { $error = TRUE;
    }

  $uid = posix_getuid();
  $u_info = posix_getpwuid($uid);
  $gid = posix_getgid();
  $g_info = posix_getgrgid($gid);

//rz_debug_show_globals('GLOBALS');

  if (!$d_liste)
    { echo "Mindestens eine Datei muss angegeben werden\n";
      $error = TRUE;
    }
  elseif (!$hide && !$write && !$free && !$error)
    { echo "Keine Leistung (hide, grantserver, clearfacl) wird angegeben\n";
      $error = TRUE;
    }

  function do_facls($d_liste)
    { global $free, $rekursiv, $execute, $hide, $group, $write, $uid;
      if ($d_liste) foreach ($d_liste as $datei)
        { $dir = $file = $link = $writeable = FALSE;
          if (is_dir($datei) ) $dir = TRUE;
          if (is_file($datei)) $file = TRUE;
          if (is_link($datei)) $link = TRUE;
          if (is_writeable($datei)) $writeable = TRUE;
/*
          echo "FILE = $datei";
          if ($dir) echo " Dir";
          if ($file) echo " File";
          if ($link) echo " Link";
          if ($writeable) echo " Wr";
          echo "\n";
*/
          if (is_link($datei)) continue;
          if ($free)
            { if ($dir || $execute)
                { if ($group) $str = 'u::rwx,g::rwx,o:r-x';
                  else        $str = 'u::rwx,g::r-x,o:r-x';
                }
              else
                { if ($group) $str = 'u::rw-,g::rw-,o:r--';
                  else        $str = 'u::rw-,g::r--,o:r--';
                }
              $c = "setfacl -s$str " . escapeshellarg($datei);
              exec($c, $x, $r);
//              echo "$c\n => $r";
            }
          else
            { if ($dir) $x = 'x';
              else $x = '-';
              if ($hide)
                { $std_rechte = Array ('o:---');
                  if (!$group) $std_rechte[] = 'g::---';

                  $def_rechte = Array ("u:787:r-$x", "u:788:r-$x", "u:789:r-$x");
                }
              if ($write)
                { $def_rechte = Array ("u:787:rw$x", "u:788:rw$x", "u:789:rw$x");
                  if ($dir)
                    { $def_rechte[] = "default:u:787:rw-";
                      $def_rechte[] = "default:u:788:rwx";
                      $def_rechte[] = "default:u:789:rw-";
                      $def_rechte[] = "default:u:$uid:rwx";
                      $def_rechte[] = "default:u::rwx";
                      if ($hide && !$group) $def_rechte[] = "default:g::---";
                      else
                        { $stat = stat($datei);
//rz_debug_show_var(filestat, $stat);
//printf('Mode %04o ', $stat[2]);
                          $gstat = (($stat[2] >> 3) & 6) + 1;
//echo " => $gstat";
                          $def_rechte[] = "default:g::$gstat";
                        }
                      if ($hide) $def_rechte[] = "default:o:---";
                      else $def_rechte[] = "default:o:r--";
                      $def_rechte[] = "default:m:rwx";
                   }
                }
              unset($str);
              if ($std_rechte) $str[] = join(',',  $std_rechte);
              if ($def_rechte) $str[] = join(',', $def_rechte);
              $str = join(',', $str);
              $c = "setfacl -r -m$str " . escapeshellarg($datei);
              exec($c, $x, $r);
//              echo "$c\n => $r";
            }
          if ($dir && $rekursiv)
            { unset ($nl);
              $dh = opendir($datei);
              while (($file = readdir($dh)) !== false)
                { if ($file != '.' && $file != '..')
                    $nl[] = "$datei/$file";
                }
              closedir($dh);
              do_facls($nl);
            }
        }
    }


  if ($error)
    { echo "usage: {$argv[0]} -[hw][g][cx][r] <Dateie[n]>\n";
    }
  else
    { do_facls($d_liste);
    }
  echo "\n";

 ?>