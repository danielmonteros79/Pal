<?

function DirList($dir) {
    if ($handle = opendir($dir)) {
        while (false !== ($file = readdir($handle))) {
            if ($file != "." && $file != ".." && $file != 'index.php') {
                $link = $dir."/".$file; 
                $i++;
                if(is_dir($dir."/".$file)) {
                    echo "
                    <br><b>Directory '$link'</b>
                    <table cellpadding=\"1\">
                        <tr>
                            <td>&nbsp&nbsp;</td>
                            <td>";
                            DirList($link);
                            echo "
                            </td>
                        </tr>
                    </table>";
                    continue;
                } else {
                    echo "<br>&bull; <a href=\"{$link}\"><b>{$link}</b></a> - ".round(filesize($link) / 1024)." Kb";
                }
            }
        }
        if($i <= 0) {
            echo "-- Folder is empty --";
        }
        closedir($handle);
    }
}

DirList(".");

?>