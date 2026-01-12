<?php

namespace System\Libraries;
if (basename($_SERVER['PHP_SELF']) == 'Flasher.php') {
    exit("Direct access to this file is not allowed.");
}

class Flasher
{
    /**
     * Set flash message (Sweetalert2)
     * @param string $type (success, error, info, warning)
     * @param string $title
     * @param string $message
     */
    public static function setFlash($type, $title, $message)
    {
        $_SESSION['flash'] = [
            'title' => $title,
            'message' => $message,
            'type' => $type
        ];
    }

    /**
     * Fire the flash message
     */
    public static function flash()
    {
        if (isset($_SESSION['flash'])) {
            $title = $_SESSION['flash']['title'];
            $message = addslashes($_SESSION['flash']['message']);
            $type = $_SESSION['flash']['type'];
            
            echo
            "
            <script>
                $(function() {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 5000,
                        timerProgressBar: true,
                    });
                    Toast.fire({
                        icon: '{$type}',
                        title: '{$message}',     
                    });
                });
            </script>
            
            ";
            unset($_SESSION['flash']);
        }
    }
}
