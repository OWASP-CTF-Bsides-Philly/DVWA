<?php
if (isset($_POST['Upload'])) {
    checkToken($_POST['user_token'] ?? '', $_SESSION['session_token'], 'index.php');
    $f = $_FILES['uploaded'] ?? [];
    $tmp = $f['tmp_name'] ?? '';
    $ok = false;
    if (($f['error'] ?? -1) === UPLOAD_ERR_OK && is_uploaded_file($tmp) && $f['size'] <= 1000000) {
        $info = @getimagesize($tmp);
        if ($info && $info[0]*$info[1] <= 16000000 && in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
            $jpeg = $info[2] === IMAGETYPE_JPEG;
            $img = $jpeg ? @imagecreatefromjpeg($tmp) : @imagecreatefrompng($tmp);
            if ($img) {
                $name = bin2hex(random_bytes(16)) . ($jpeg ? '.jpg' : '.png');
                $path = DVWA_WEB_PAGE_TO_ROOT . 'hackable/uploads/' . $name;
                $ok = $jpeg ? imagejpeg($img, $path, 90) : imagepng($img, $path);
                imagedestroy($img);
                if ($ok) $html .= "<pre><a href='$path'>$name</a> succesfully uploaded!</pre>";
            }
        }
    }
    if (!$ok) $html .= '<pre>Your image was not uploaded. We can only accept JPEG or PNG images.</pre>';
}
generateSessionToken();
?>
