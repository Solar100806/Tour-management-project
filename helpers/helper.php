<?php

//upload file
if (!function_exists('upload_file')) {
    function upload_file($folder, $file)
    {
        if ($folder == "") {
            $targetFile = time() . '-' . $file["name"];
        } else {
            $targetFile = $folder . '/' . time() . '-' . $file["name"];
        }

        if (move_uploaded_file($file["tmp_name"], PATH_UPLOAD_IMAGE . $targetFile)) {
            return $targetFile;
        }

        throw new Exception('Upload file không thành công!');
    }
}
